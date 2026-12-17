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
        <title>Cart | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="page-heading">
                YOUR CART
                <h1>My Cart</h1>
                <p>Review the items you have added to your cart.</p>
            </div>
            <?php if ($message != "") { ?>
                <p><?php echo $message; ?></p>
            <?php } ?>
            <div class="product-grid">
                <?php require __DIR__ . "/search.php"; ?>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
