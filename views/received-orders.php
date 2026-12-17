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
        <title>Received Orders | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>

        <div class="wrap page-main">
            <div class="page-heading">
                <h1>Received Orders</h1>
                <p>View orders placed for your listed products.</p>
            </div>

            <div class="product-grid">
                <?php if (mysqli_num_rows($result) == 0) { ?>
                    <p>No orders found.</p>
                <?php } ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <div class="product-card">
                        <?php if (!empty($row["image"])) { ?>
                            <div class="product-image">
                                <img class="listing-photo" src="../uploads/<?php echo htmlspecialchars($row["image"]); ?>" alt="Product image">
                            </div>
                        <?php } ?>

                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($row["product_name"]); ?></h3>
                            <p>Order ID: #<?php echo $row["id"]; ?></p>
                            <p>Buyer: <?php echo htmlspecialchars($row["buyer"]); ?></p>
                            <p>Order Date: <?php echo $row["order_date"]; ?></p>
                            <p>Type: <?php echo htmlspecialchars($row["type"]); ?></p>
                            <div class="price">
                                <?php if ($row["type"] == "Exchange") { ?>
                                    Exchange
                                <?php } else { ?>
                                    ৳<?php echo $row["price"]; ?>
                                    <?php if ($row["type"] == "Rent") { ?>
                                        /day
                                    <?php } ?>
                                <?php } ?>
                            </div>
                            <p>Confirmed</p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
