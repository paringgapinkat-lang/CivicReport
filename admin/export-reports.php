<?php

require '../config/database.php';
require '../includes/auth.php';

admin_required();

// Pemisah kolom. Excel dengan pengaturan regional Indonesia memakai ";"
// Ganti ke ',' jika Excel kamu memakai koma.
const CSV_DELIMITER = ';';

$allowedStatuses = [
    'Pending',
    'Verified',
    'In Progress',
    'Resolved',
    'Rejected'
];

// Filter status (opsional)
$status = $_GET['status'] ?? '';

if ($status !== '' && !in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    exit('Invalid status filter');
}

$sql = 'SELECT
            r.report_code,
            u.name AS citizen,
            r.category,
            r.location,
            r.maps_url,
            r.description,
            r.status,
            r.admin_note,
            r.created_at,
            r.photo_path AS legacy_photo,
            (SELECT COUNT(*)
             FROM report_photos p
             WHERE p.report_id = r.id) AS photo_count,
            (SELECT GROUP_CONCAT(p.photo_path ORDER BY p.id SEPARATOR " | ")
             FROM report_photos p
             WHERE p.report_id = r.id) AS photo_paths
        FROM reports r
        JOIN users u ON u.id = r.user_id';

$params = [];

if ($status !== '') {
    $sql .= ' WHERE r.status = ?';
    $params[] = $status;
}

$sql .= ' ORDER BY r.created_at DESC';

$query = $pdo->prepare($sql);
$query->execute($params);

/**
 * Cegah CSV/formula injection: sel yang diawali = + - @
 * bisa dijalankan sebagai rumus oleh Excel.
 */
function csvSafe($value): string
{
    $value = (string) ($value ?? '');

    if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
        return "'" . $value;
    }

    return $value;
}

$filename = 'civic-reports'
    . ($status !== '' ? '-' . strtolower(str_replace(' ', '-', $status)) : '')
    . '-' . date('Ymd-His') . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

$out = fopen('php://output', 'w');

// BOM supaya Excel membaca UTF-8 dengan benar
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'Report ID',
    'Citizen',
    'Category',
    'Location',
    'Google Maps Link',
    'Description',
    'Status',
    'Admin Note',
    'Submitted At',
    'Photo Count',
    'Photo Paths'
], CSV_DELIMITER, '"', '');

while ($row = $query->fetch()) {

    $photoCount = (int) $row['photo_count'];
    $photoPaths = $row['photo_paths'];

    // Fallback untuk laporan lama yang hanya punya photo_path
    if ($photoCount === 0 && !empty($row['legacy_photo'])) {
        $photoCount = 1;
        $photoPaths = $row['legacy_photo'];
    }

    fputcsv($out, [
        csvSafe($row['report_code']),
        csvSafe($row['citizen']),
        csvSafe($row['category']),
        csvSafe($row['location']),
        csvSafe($row['maps_url']),
        csvSafe(preg_replace('/\s+/', ' ', $row['description'])),
        csvSafe($row['status']),
        csvSafe(preg_replace('/\s+/', ' ', (string) $row['admin_note'])),
        csvSafe($row['created_at']),
        $photoCount,
        csvSafe($photoPaths)
    ], CSV_DELIMITER, '"', '');
}

fclose($out);
exit;