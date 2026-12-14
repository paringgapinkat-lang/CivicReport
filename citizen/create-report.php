<?php

require '../config/database.php';
require '../includes/auth.php';

login_required();

if ($_SESSION['role'] !== 'citizen') {
    header('Location: ../admin/dashboard.php');
    exit;
}

const MAX_PHOTOS    = 3;
const MAX_PHOTO_SIZE = 5 * 1024 * 1024; // 5 MB per foto

$error = '';

$allowedCategories = [
    'Road Damage',
    'Streetlight',
    'Drainage',
    'Public Facility',
    'Other'
];

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png'
];

/**
 * Ubah struktur $_FILES['photos'] (array of arrays)
 * menjadi list file per item, dan buang slot kosong.
 */
function normalizePhotos(array $files): array
{
    $result = [];

    if (!isset($files['name']) || !is_array($files['name'])) {
        return $result;
    }

    foreach ($files['name'] as $i => $name) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $result[] = [
            'name'     => $name,
            'tmp_name' => $files['tmp_name'][$i],
            'error'    => $files['error'][$i],
            'size'     => $files['size'][$i],
        ];
    }

    return $result;
}

/**
 * Validasi link Google Maps (harus http/https dan domain Google).
 */
function isValidMapsUrl(string $url): bool
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $scheme = strtolower(parse_url($url, PHP_URL_SCHEME) ?? '');
    $host   = strtolower(parse_url($url, PHP_URL_HOST) ?? '');

    if (!in_array($scheme, ['http', 'https'], true)) {
        return false;
    }

    return (bool) preg_match(
        '/(^|\.)google\.[a-z.]+$|(^|\.)goo\.gl$/',
        $host
    );
}

$category    = '';
$location    = '';
$mapsUrl     = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Jika total ukuran upload melebihi post_max_size, PHP mengosongkan $_POST
    if (
        empty($_POST) &&
        empty($_FILES) &&
        (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0
    ) {
        $error = 'Total upload size is too large. Please use smaller photos.';
    } else {

        // Ambil data form
        $category    = $_POST['category'] ?? '';
        $location    = trim($_POST['location'] ?? '');
        $mapsUrl     = trim($_POST['maps_url'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $photos      = normalizePhotos($_FILES['photos'] ?? []);
        $validPhotos = []; // berisi [tmp_name, ext]

        // Validasi semua kolom wajib
        if (
            !in_array($category, $allowedCategories, true) ||
            $location === '' ||
            $mapsUrl === '' ||
            $description === ''
        ) {
            $error = 'Please complete all required fields.';
        }

        // Validasi link Google Maps
        elseif (!isValidMapsUrl($mapsUrl)) {
            $error = 'Please enter a valid Google Maps link.';
        }

        // Minimal 1 foto
        elseif (count($photos) < 1) {
            $error = 'Please upload at least 1 photo.';
        }

        // Maksimal 3 foto
        elseif (count($photos) > MAX_PHOTOS) {
            $error = 'You can upload a maximum of ' . MAX_PHOTOS . ' photos.';
        }

        // Validasi tiap foto
        else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);

            foreach ($photos as $photo) {

                if ($photo['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Photo upload failed. Please try again.';
                    break;
                }

                if ($photo['size'] > MAX_PHOTO_SIZE) {
                    $error = 'Each photo must not exceed 5 MB.';
                    break;
                }

                $mimeType = $finfo->file($photo['tmp_name']);

                if (!isset($allowedTypes[$mimeType])) {
                    $error = 'Only JPG and PNG images are allowed.';
                    break;
                }

                $validPhotos[] = [
                    'tmp_name' => $photo['tmp_name'],
                    'ext'      => $allowedTypes[$mimeType],
                ];
            }
        }

        // Simpan foto + report
        if ($error === '') {

            $uploadDir  = __DIR__ . '/../uploads/reports/';
            $savedPaths = []; // path relatif yang sudah tersimpan di disk

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Pindahkan semua foto ke folder uploads
            foreach ($validPhotos as $photo) {
                $filename = bin2hex(random_bytes(16)) . '.' . $photo['ext'];

                if (move_uploaded_file($photo['tmp_name'], $uploadDir . $filename)) {
                    $savedPaths[] = 'uploads/reports/' . $filename;
                } else {
                    $error = 'Unable to save uploaded photo.';
                    break;
                }
            }

            if ($error === '') {

                $reportCode = 'CR-' . date('ymd') . '-'
                    . strtoupper(bin2hex(random_bytes(3)));

                try {
                    $pdo->beginTransaction();

                    // photo_path tetap diisi foto pertama
                    // supaya halaman lama (dashboard/admin) tetap jalan
                    $query = $pdo->prepare(
                        'INSERT INTO reports
                        (user_id, report_code, category, location,
                        description, photo_path, maps_url)
                        VALUES (?, ?, ?, ?, ?, ?, ?)'
                    );

                    $query->execute([
                        $_SESSION['user_id'],
                        $reportCode,
                        $category,
                        $location,
                        $description,
                        $savedPaths[0],
                        $mapsUrl
                    ]);

                    $reportId = (int) $pdo->lastInsertId();

                    $photoQuery = $pdo->prepare(
                        'INSERT INTO report_photos (report_id, photo_path)
                        VALUES (?, ?)'
                    );

                    foreach ($savedPaths as $path) {
                        $photoQuery->execute([$reportId, $path]);
                    }

                    $pdo->commit();

                    header('Location: dashboard.php');
                    exit;

                } catch (Throwable $e) {

                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    $error = 'Unable to submit report. Please try again.';
                }
            }

            // Jika gagal, hapus semua foto yang sudah terlanjur tersimpan
            if ($error !== '') {
                foreach ($savedPaths as $path) {
                    $file = __DIR__ . '/../' . $path;

                    if (file_exists($file)) {
                        unlink($file);
                    }
                }
            }
        }
    }
}

$pageTitle = 'Submit report';

require '../includes/header.php';

?>

<div class="heading">
    <div>
        <p class="eyebrow">CITIZEN PORTAL</p>

        <h1>Submit a report</h1>

        <p>
            Tell the local government about an infrastructure issue.
        </p>

        <!-- Back to Dashboard -->
        <a href="dashboard.php" class="back-link">
            ← Back to Dashboard
        </a>
    </div>
</div>

<section class="card form-card">

    <?php if ($error): ?>
        <p class="alert"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="report-form">

        <!-- Issue Category -->
        <label>
            Issue Category

            <select name="category" required>
                <option value="">Choose category</option>

                <?php foreach ($allowedCategories as $cat): ?>
                    <option
                        value="<?= h($cat) ?>"
                        <?= ($category === $cat) ? 'selected' : '' ?>
                    >
                        <?= h($cat) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </label>

        <!-- Location Address -->
        <label>
            Location Address

            <input
                type="text"
                name="location"
                value="<?= h($location) ?>"
                placeholder="e.g. Jl. Example, Cikarang"
                required
            >
        </label>

        <!-- Google Maps Link -->
        <label>
            Google Maps Location Link

            <input
                type="url"
                name="maps_url"
                value="<?= h($mapsUrl) ?>"
                placeholder="Paste your Google Maps link here"
                required
            >

            <small>
                Open Google Maps, select the location,
                then copy and paste the share link.
            </small>
        </label>

        <!-- Photo Evidence -->
        <label>
            Photo Evidence (1–3 photos)

            <input
                type="file"
                name="photos[]"
                id="photos"
                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                multiple
                required
            >

            <small>
                Upload 1 to 3 photos (JPG or PNG). Maximum 5 MB per photo.
                Hold Ctrl/Shift to select multiple files.
            </small>
            <small id="photo-info"></small>
        </label>

        <!-- Description -->
        <label>
            Description

            <textarea
                name="description"
                rows="5"
                placeholder="Describe the infrastructure issue..."
                required
            ><?= h($description) ?></textarea>
        </label>

        <!-- Form Actions -->
        <div class="form-actions">

            <button type="submit">
                Submit Report
            </button>

            <a
                href="dashboard.php"
                class="button secondary"
                onclick="return confirm('Are you sure you want to cancel? All entered information will be discarded.');"
            >
                Cancel
            </a>

        </div>

    </form>

</section>

<script>
(function () {
    const MAX_PHOTOS = 3;
    const MAX_SIZE = 5 * 1024 * 1024;
    const allowed = ['image/jpeg', 'image/png'];

    const input = document.getElementById('photos');
    const info = document.getElementById('photo-info');

    function validate() {
        const files = Array.from(input.files);
        let message = '';

        if (files.length > MAX_PHOTOS) {
            message = 'You can upload a maximum of 3 photos.';
        } else {
            for (const f of files) {
                if (!allowed.includes(f.type)) {
                    message = f.name + ' is not a JPG or PNG image.';
                    break;
                }
                if (f.size > MAX_SIZE) {
                    message = f.name + ' is larger than 5 MB.';
                    break;
                }
            }
        }

        if (message) {
            input.value = '';
            info.textContent = message;
            info.style.color = '#c0392b';
        } else {
            info.style.color = '';
            info.textContent = files.length
                ? files.length + ' photo(s) selected: '
                  + files.map(f => f.name).join(', ')
                : '';
        }
    }

    input.addEventListener('change', validate);
})();
</script>

<?php require '../includes/footer.php'; ?>