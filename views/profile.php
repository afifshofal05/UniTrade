<?php
if (!isset($_SESSION["id"])) {
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profile | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="auth-box profile-box">
                <div class="auth-title">
                    <h1>My Profile</h1>
                    <p>Manage your personal information</p>
                </div>
                <form method="post">
                    <div class="field">
                        <label for="fullname">Full Name</label>
                        <input id="fullname" name="fullname" value="<?php echo htmlspecialchars($name); ?>">
                    </div>
                    <div class="field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <button class="btn primary full" name="update" type="submit">Update Information</button>
                    <p style="color:red;"><?php echo $error; ?></p>
                    <p style="color:green;"><?php echo $message; ?></p>
                </form>
                <hr>
                <h2>Change Password</h2>
                <form method="post">
                    <div class="field">
                        <label for="current">Current Password</label>
                        <input type="password" id="current" name="current">
                    </div>
                    <div class="field">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <div class="field">
                        <label for="confirm">Confirm New Password</label>
                        <input type="password" id="confirm" name="confirm">
                    </div>
                    <button class="btn primary full" name="changePassword" type="submit">Change Password</button>
                    <p style="color:red;"><?php echo $passwordError; ?></p>
                    <p style="color:green;"><?php echo $passwordMessage; ?></p>
                </form>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
