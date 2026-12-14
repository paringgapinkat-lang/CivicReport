<?php

require '../config/database.php';
require '../includes/auth.php';

admin_required();

$id = (int) ($_GET['id'] ?? 0);

$allowedStatuses = [
    'Pending',
    'Verified',
    'In Progress',
    'Resolved',
    'Rejected'
];

// Ambil data laporan
$query = $pdo->prepare(
    'SELECT r.*, u.name AS citizen
     FROM reports r
     JOIN users u ON u.id = r.user_id
     WHERE r.id = ?'
);
$query->execute([$id]);
$r = $query->fetch();

if (!$r) {
    http_response_code(404);
    exit('Report not found');
}

// Ambil semua foto laporan
$photoQuery = $pdo->prepare(
    'SELECT photo_path
     FROM report_photos
     WHERE report_id = ?
     ORDER BY id ASC'
);
$photoQuery->execute([$id]);
$photos = $photoQuery->fetchAll(PDO::FETCH_COLUMN);

// Fallback untuk laporan lama yang hanya punya photo_path
if (!$photos && !empty($r['photo_path'])) {
    $photos = [$r['photo_path']];
}

$error = '';

// Proses update status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? '';
    $note   = trim($_POST['admin_note'] ?? '');

    if (!in_array($status, $allowedStatuses, true)) {
        $error = 'Invalid status';
    } else {
        $update = $pdo->prepare(
            'UPDATE reports
             SET status = ?, admin_note = ?
             WHERE id = ?'
        );
        $update->execute([$status, $note, $id]);

        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Update report';

require '../includes/header.php';

?>

<div class="heading">
    <div>
        <p class="eyebrow">GOVERNMENT ADMIN PORTAL</p>

        <h1>Manage report</h1>

        <p>
            <?= h($r['report_code']) ?>
            · submitted by <?= h($r['citizen']) ?>
        </p>
    </div>

    <a class="button secondary" href="dashboard.php">Back</a>
</div>

<section class="card form-card">

    <!-- Detail laporan -->
    <h3>
        <?= h($r['category']) ?>
        · <?= h($r['location']) ?>
    </h3>

    <p><?= nl2br(h($r['description'])) ?></p>

    <hr>

    <!-- Foto bukti -->
    <h3>Photo Evidence (<?= count($photos) ?>)</h3>

    <?php if ($photos): ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px;margin:10px 0;">

            <?php foreach ($photos as $i => $path): ?>
                <a href="../<?= h($path) ?>" target="_blank" rel="noopener">
                    <img
                        src="../<?= h($path) ?>"
                        alt="Report evidence <?= $i + 1 ?>"
                        style="width:100%;height:180px;object-fit:cover;border-radius:10px;"
                    >
                </a>
            <?php endforeach; ?>

        </div>

        <small>Click a photo to view the full image.</small>
    <?php else: ?>
        <p class="muted">No photo uploaded for this report.</p>
    <?php endif; ?>

    <hr>

    <!-- Google Maps -->
    <h3>Google Maps Location</h3>

    <?php if (!empty($r['maps_url'])): ?>
        <p>
            <a
                class="button secondary"
                href="<?= h($r['maps_url']) ?>"
                target="_blank"
                rel="noopener noreferrer"
            >
                Open Location in Google Maps
            </a>
        </p>
    <?php else: ?>
        <p class="muted">No Google Maps link provided.</p>
    <?php endif; ?>

    <hr>

    <!-- Form update status -->
    <?php if ($error): ?>
        <p class="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <h3>Update Report Status</h3>

    <form method="post">

        <label>
            Status

            <select name="status">
                <?php foreach ($allowedStatuses as $s): ?>
                    <option <?= $r['status'] === $s ? 'selected' : '' ?>>
                        <?= h($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Admin note

            <textarea name="admin_note" rows="3"><?= h($r['admin_note'] ?? '') ?></textarea>
        </label>

        <button type="submit">Save update</button>

    </form>

</section>

<?php require '../includes/footer.php'; ?>