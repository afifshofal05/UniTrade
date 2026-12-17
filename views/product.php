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
        <title>Product Details | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <a class="back-link" href="marketplace.php">Back to marketplace</a>
            <?php if ($row) { ?>
                <div class="details-layout">
                    <div class="detail-art">
                        <img class="detail-photo" src="../uploads/<?php echo htmlspecialchars($row["image"]); ?>">
                    </div>
                    <div class="detail-info">
                        <span>
                            <?php echo htmlspecialchars($row["category"]); ?>
                            |
                            <?php echo htmlspecialchars($row["type"]); ?>
                        </span>
                        <h1><?php echo htmlspecialchars($row["name"]); ?></h1>
                        <div class="price">
                            <?php
                            if ($row["type"] == "Exchange") {
                                echo "Exchange";
                            }
                            else {
                                echo "৳".$row["price"];
                                if ($row["type"] == "Rent") {
                                    echo "/day";
                                }
                            }
                            ?>
                        </div>
                        <p>
                            Condition:
                            <?php echo htmlspecialchars($row["condition"]); ?>
                        </p>
                        <p>
                            Seller:
                            <?php echo htmlspecialchars($row["seller"]); ?>
                        </p>
                        <p><?php echo htmlspecialchars($row["description"]); ?></p>
                        <?php if ($row["user_id"] != $_SESSION["id"]) { ?>
                            <a class="btn primary" href="mailto:<?php echo htmlspecialchars($row["email"]); ?>">Contact Seller</a>
                        <?php } ?>
                        <?php require __DIR__ . "/buttons.php"; ?>
                    </div>
                </div>
            <?php
            }
            else {
                echo "Product not found.";
            }
            ?>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
