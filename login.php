<?php
// login.php
require_once 'db.php';
include_once 'header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please fill in both email and password fields.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    header("Location: admin/admin_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Invalid email or password combination.";
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 480px; margin: 2rem auto; padding: 2.5rem; border: 1px solid var(--warm-sand); border-radius: 6px; background-color: var(--bg-white);">
    <h2 style="text-align: center; margin-bottom: 0.5rem; font-size: 2rem;">Welcome Back</h2>
    <p style="text-align: center; color: #666; margin-bottom: 2rem; font-size: 0.95rem;">Access your Arora Events portal account.</p>

    <?php if (!empty($error)): ?>
        <div style="background-color: #F8D7DA; color: #721C24; padding: 0.8rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.4rem; font-size: 0.95rem; color: var(--primary-dark);">Email Address</label>
            <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--warm-sand); border-radius: 4px; font-family: 'Book Antiqua', serif; outline: none;" placeholder="name@example.com">
        </div>

        <div style="margin-bottom: 1.8rem;">
            <label style="display: block; margin-bottom: 0.4rem; font-size: 0.95rem; color: var(--primary-dark);">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--warm-sand); border-radius: 4px; font-family: 'Book Antiqua', serif; outline: none;" placeholder="••••••••">
        </div>

        <button type="submit" class="btn-luxury" style="width: 100%; padding: 0.8rem; font-size: 1.05rem;">Sign In</button>
    </form>

    <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #666;">
        Don't have an account? <a href="register.php" style="color: var(--primary-dark); text-decoration: underline;">Register</a>
    </p>
</div>

<?php include_once 'footer.php'; ?>