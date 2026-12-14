<?php

require '../config/database.php';
require '../includes/auth.php';

login_required();

if ($_SESSION['role'] !== 'citizen') {
    header('Location: ../admin/dashboard.php');
    exit;
}

$query = $pdo->prepare(
    'SELECT * FROM reports
     WHERE user_id = ?
     ORDER BY created_at DESC'
);
$query->execute([$_SESSION['user_id']]);
$reports = $query->fetchAll();

$pageTitle = 'Citizen dashboard';

require '../includes/header.php';

?>

<div class="heading">
    <div>
        <p class="eyebrow">CITIZEN PORTAL</p>

        <h1>Your dashboard</h1>

        <p>
            Welcome, <?= h($_SESSION['name']) ?>.
            Track your community reports.
        </p>
    </div>

    <a class="button" href="create-report.php">
        + Submit a report
    </a>
</div>

<!-- Statistik -->
<div class="stats">

    <div class="card">
        <small>Total reports</small>
        <h2><?= count($reports) ?></h2>
    </div>

    <div class="card">
        <small>Pending</small>
        <h2>
            <?= count(array_filter($reports, fn($r) => $r['status'] === 'Pending')) ?>
        </h2>
    </div>

    <div class="card">
        <small>In progress</small>
        <h2>
            <?= count(array_filter($reports, fn($r) => $r['status'] === 'In Progress')) ?>
        </h2>
    </div>

    <div class="card">
        <small>Resolved</small>
        <h2>
            <?= count(array_filter($reports, fn($r) => $r['status'] === 'Resolved')) ?>
        </h2>
    </div>

</div>

<!-- Daftar laporan -->
<section class="card">

    <h2>My reports</h2>

    <div class="scroll">
        <table>
            <tr>
                <th>Report ID</th>
                <th>Category</th>
                <th>Location</th>
                <th>Status</th>
            </tr>

            <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?= h($r['report_code']) ?></td>
                    <td><?= h($r['category']) ?></td>
                    <td><?= h($r['location']) ?></td>
                    <td>
                        <span class="pill"><?= h($r['status']) ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if (!$reports): ?>
        <p>No reports yet. Submit your first report.</p>
    <?php endif; ?>

</section>

<?php require '../includes/footer.php'; ?>