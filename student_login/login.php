<?php
session_start();

$firstName = '';
$lastName = '';
$welcomeMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
    $lastName = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';

    if ($firstName !== '' && $lastName !== '') {
        $_SESSION['user_full_name'] = $firstName . ' ' . $lastName;
        $welcomeMessage = 'Welcome, ' . htmlspecialchars($_SESSION['user_full_name']);
    } else {
        $welcomeMessage = 'Please enter both first and last name.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Name Login</title>
    <link rel="stylesheet" href="assets/style.css">
    <meta name="color-scheme" content="dark light">
</head>
<body>
    <div class="container">
        <div class="card card-enter">
            <div class="brand">
                <div class="brand-logo"></div>
                <h1 class="title">Sign in with your name</h1>
            </div>
            <p class="subtitle">Demo login — just enter your name to continue.</p>

            <?php if ($welcomeMessage !== ''): ?>
                <div class="message"><?php echo htmlspecialchars($welcomeMessage); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="row">
                    <div>
                        <label for="firstname">First name</label>
                        <input id="firstname" class="input" type="text" name="firstname" placeholder="John" value="<?php echo htmlspecialchars($firstName); ?>" required>
                    </div>
                    <div>
                        <label for="lastname">Last name</label>
                        <input id="lastname" class="input" type="text" name="lastname" placeholder="Doe" value="<?php echo htmlspecialchars($lastName); ?>" required>
                    </div>
                </div>
                <div class="actions">
                    <a class="link" href="view.php">Go to records</a>
                    <button class="btn" type="submit">Continue</button>
                </div>
            </form>
            <div class="footer">No account needed — this is a demo screen.</div>
        </div>
    </div>
</body>
</html>


