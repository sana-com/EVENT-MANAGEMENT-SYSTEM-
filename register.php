<?php
// register.php
require_once 'db.php';
include_once 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $error = "An account with this email already exists.";
            } else {
                // Hash password securely
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user into database (Default role: 'user')
                $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
                if ($insertStmt->execute([$name, $email, $hashed_password])) {
                    $success = "Registration successful! You may now <a href='login.php' style='color: #6B2C2C; font-weight: bold;'>sign in</a>.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        } catch (PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 480px; margin: 2rem auto; padding: 2.5rem; border: 1px solid var(--warm-sand); border-radius: 6px; background-color: var(--bg-white);">
    <h2 style="text-align: center; margin-bottom: 0.5rem; font-size: 2rem;">Create Account</h2>
    <p style="text-align: center; color: #666; margin-bottom: 2rem; font-size: 0.95rem;">Join Arora Events to register for exclusive symposia & workshops.</p>

    <?php if (!empty($error)): ?>
        <div style="background-color: #F8D7DA; color: #721C24; padding: 0.8rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div style="background-color: #D4EDDA; color: #155724; padding: 0.8rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.9rem;">
            <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <div style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.4rem; font-size: 0.95rem; color: var(--primary-dark);">Full Name</label>
            <input type="text" name="name" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--warm-sand); border-radius: 4px; font-family: 'Book Antiqua', serif; outline: none;" placeholder="Enter your full name">
        </div>

        <div style="margin-bottom: 1.2rem;">
            <label style="display: block; margin-bottom: 0.4rem; font-size: 0.95rem; color: var(--primary-dark);">Email Address</label>
            <input type="email" name="email" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--warm-sand); border-radius: 4px; font-family: 'Book Antiqua', serif; outline: none;" placeholder="name@example.com">
        </div>

        <div style="margin-bottom: 1.8rem;">
            <label style="display: block; margin-bottom: 0.4rem; font-size: 0.95rem; color: var(--primary-dark);">Password</label>
            <input type="password" name="password" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--warm-sand); border-radius: 4px; font-family: 'Book Antiqua', serif; outline: none;" placeholder="••••••••">
        </div>

        <button type="submit" class="btn-luxury" style="width: 100%; padding: 0.8rem; font-size: 1.05rem;">Register</button>
    </form>

    <p style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #666;">
        Already have an account? <a href="login.php" style="color: var(--primary-dark); text-decoration: underline;">Sign In</a>
    </p>
</div>

<?php include_once 'includes/footer.php'; ?>