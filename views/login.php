<?php
if (!isset($error)) {
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login / Register | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <div class="nav wrap auth-nav">
                <img class="site-logo" src="../product images/Logo.png" alt="UniTrade">
            </div>
        </header>
        <div class="wrap page-main">
            <div class="auth-box">
                <div class="auth-title">
                    <h1>
                        Welcome to
                        <span class="welcome-logo">UniTrade</span>
                    </h1>
                    <p>Your campus Your marketplace</p>
                </div>
                <div class="auth-tabs">
                    <a class="btn secondary" href="login.php">Login</a>
                    <a class="btn secondary" href="registration.php">Register</a>
                </div>
                <form method="post">
                    <div class="field">
                        <label>Email</label>
                        <input name="email" type="email" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="field">
                        <label>Password</label>
                        <input name="password" type="password">
                    </div>
                    <button class="btn primary full" type="submit">Login</button>
                    <p style="color:red;"><?php echo $error; ?></p>
                </form>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
