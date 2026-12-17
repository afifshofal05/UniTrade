<?php
if (!isset($result)) {
    exit();
}
?>
<?php if (mysqli_num_rows($result) == 0) { ?>
    <p>No items found.</p>
<?php
}
while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="product-card">
        <div class="product-image">
            <img class="listing-photo" src="../uploads/<?php echo htmlspecialchars($row["image"]); ?>" alt="<?php echo htmlspecialchars($row["name"]); ?>">
            <span class="pill"><?php echo htmlspecialchars($row["type"]); ?></span>
        </div>
        <div class="product-info">
            <p>
                <?php echo htmlspecialchars($row["category"]); ?>
                |
                <?php echo htmlspecialchars($row["condition"]); ?>
            </p>
            <h3><?php echo htmlspecialchars($row["name"]); ?></h3>
            <div class="product-bottom">
                <span class="price"><?php
                    if ($row["type"] == "Exchange") {
                        echo "Exchange";
                    }
                    else {
                        echo "৳".$row["price"];
                        if ($row["type"] == "Rent") {
                            echo "/day";
                        }
                    }
                    ?></span>
                <a href="product.php?id=<?php echo $row["id"]; ?>">View Details</a>
            </div>
            <?php if (isset($mine)) { ?>
                <a class="btn secondary" href="editProduct.php?id=<?php echo $row["id"]; ?>">Edit</a>
                <form method="post" action="my-listings.php">
                    <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
                    <button class="btn secondary full" name="delete">Delete</button>
                </form>
            <?php
            }
            else {
                require __DIR__ . "/buttons.php";
            }
            ?>
        </div>
    </div>
<?php } ?>
