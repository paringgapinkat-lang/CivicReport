
<?php
require '../config/database.php';
require '../includes/auth.php';

admin_required();

$currentUserId = (int) $_SESSION['user_id'];
$message = '';
$error = '';

// Handle role changes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $targetId = (int) ($_POST['user_id'] ?? 0);
    $newRole = $_POST['new_role'] ?? '';

    if ($targetId === $currentUserId) {
        $error = "You cannot change your own role.";
    } elseif (!in_array($newRole, ['admin', 'citizen'], true)) {
        $error = "Invalid role selected.";
    } else {
        $stmt = $pdo->prepare(
            "UPDATE users SET role = ? WHERE id = ?"
        );
        $stmt->execute([$newRole, $targetId]);

        $message = "User role updated successfully.";
    }
}

// Create a new admin account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_admin'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid name and email.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, 'admin')"
            );

            $stmt->execute([$name, $email, $hashedPassword]);

            $message = "New admin account created successfully.";
        }
    }
}

// Get all users
$users = $pdo->query(
    "SELECT id, name, email, role, created_at
     FROM users
     ORDER BY created_at DESC"
)->fetchAll();

$pageTitle = 'User Management';
require '../includes/header.php';
?>

<div class="heading">
    <div>
        <p class="eyebrow">GOVERNMENT ADMIN PORTAL</p>
        <h1>User Management</h1>
        <p>Manage citizen and administrator accounts.</p>
    </div>
    <a href="dashboard.php">Back to Dashboard</a>
</div>

<?php if ($message): ?>
    <div class="card">
        <p><?= h($message) ?></p>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="card">
        <p><?= h($error) ?></p>
    </div>
<?php endif; ?>

<section class="card">
    <h2>Create Admin Account</h2>

    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" minlength="8" required>

        <button class="btn" type="submit" name="create_admin">
            Create Admin
        </button>
    </form>
</section>

<section class="card">
    <h2>Registered Users</h2>

    <div class="scroll">
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered</th>
                <th>Action</th>
            </tr>

            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= h($user['name']) ?></td>
                <td><?= h($user['email']) ?></td>
                <td><?= h(ucfirst($user['role'])) ?></td>
                <td><?= h($user['created_at']) ?></td>

                <td>
                    <?php if ((int)$user['id'] !== $currentUserId): ?>
                        <form method="POST">
                            <input type="hidden" name="user_id"
                                   value="<?= (int)$user['id'] ?>">

                            <input type="hidden" name="new_role"
                                   value="<?= $user['role'] === 'admin' ? 'citizen' : 'admin' ?>">

                            <button type="submit" name="change_role">
                                <?= $user['role'] === 'admin'
                                    ? 'Make Citizen'
                                    : 'Make Admin' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <small>Current Account</small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<?php require '../includes/footer.php'; ?>
