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
        <title>
            <?php echo $category; ?>
            | UniTrade
        </title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="page-heading">
                <h1><?php echo $category; ?></h1>
                <p>Explore items in this category.</p>
            </div>
            <div class="results-heading">
                <h2>Available items</h2>
            </div>
            <div class="product-grid">
                <?php require __DIR__ . "/search.php"; ?>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
