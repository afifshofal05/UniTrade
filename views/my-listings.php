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
        <title>My Listings | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="page-heading">
                YOUR ITEMS
                <h1>My listings</h1>
            </div>
            <div class="product-grid">
                <?php require __DIR__ . "/search.php"; ?>
            </div>
            <a class="btn primary" href="sell.php">+ Create a Listing</a>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
