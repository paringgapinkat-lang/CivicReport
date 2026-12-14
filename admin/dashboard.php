<?php

require '../config/database.php';
require '../includes/auth.php';

admin_required();

$rows = $pdo->query(
    'SELECT r.*, u.name AS citizen
     FROM reports r
     JOIN users u ON u.id = r.user_id
     ORDER BY r.created_at DESC'
)->fetchAll();

$pageTitle = 'Admin dashboard';

require '../includes/header.php';

?>

<div class="heading">
    <div>
        <p class="eyebrow">GOVERNMENT ADMIN PORTAL</p>

        <h1>Report management</h1>

        <p>
            Review and manage public infrastructure complaints.
        </p>
    </div>

    <!-- Export -->
    <form method="get" action="export-reports.php" class="form-actions">
        <button type="submit">Export</button>
    </form>
</div>

<!-- Statistik -->
<div class="stats">

    <div class="card">
        <small>Total reports</small>
        <h2><?= count($rows) ?></h2>
    </div>

    <div class="card">
        <small>Pending</small>
        <h2>
            <?= count(array_filter($rows, fn($r) => $r['status'] === 'Pending')) ?>
        </h2>
    </div>

    <div class="card">
        <small>In progress</small>
        <h2>
            <?= count(array_filter($rows, fn($r) => $r['status'] === 'In Progress')) ?>
        </h2>
    </div>

    <div class="card">
        <small>Resolved</small>
        <h2>
            <?= count(array_filter($rows, fn($r) => $r['status'] === 'Resolved')) ?>
        </h2>
    </div>

</div>

<!-- Daftar laporan masuk -->
<section class="card">

    <h2>Incoming reports</h2>

    <div class="scroll">
        <table>
            <tr>
                <th>Report ID</th>
                <th>Citizen</th>
                <th>Category</th>
                <th>Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?= h($r['report_code']) ?></td>
                    <td><?= h($r['citizen']) ?></td>
                    <td><?= h($r['category']) ?></td>
                    <td><?= h($r['location']) ?></td>
                    <td><?= h($r['status']) ?></td>
                    <td>
                        <a href="update-status.php?id=<?= (int) $r['id'] ?>">
                            Manage
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <?php if (!$rows): ?>
        <p>No reports received yet.</p>
    <?php endif; ?>

</section>

<?php require '../includes/footer.php'; ?>