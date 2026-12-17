<?php
if (!isset($row)) {
    exit();
}
?>
<?php if ($row["user_id"] != $_SESSION["id"]) { ?>
    <form method="post" action="cart.php">
        <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
        <button class="add-cart-btn" name="<?php
            if (isset($cartPage)) {
                echo "remove";
            }
            else {
                echo "add";
            }
            ?>"><?php
        if (isset($cartPage)) {
            echo "Remove from Cart";
        }
        else {
            echo "Add to Cart";
        }
        ?></button>
    </form>
    <?php if (isset($cartPage)) { ?>
        <form method="post" action="cart.php">
            <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
            <button class="btn secondary full" name="confirm">Confirm Order</button>
        </form>
    <?php
    }
    else {
    ?>
        <form method="post" action="wishlist.php">
            <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
            <button class="btn secondary full" name="<?php
                if (isset($wishlistPage)) {
                    echo "remove";
                }
                else {
                    echo "add";
                }
                ?>"><?php
        if (isset($wishlistPage)) {
            echo "Remove from Wishlist";
        }
        else {
            echo "Add to Wishlist";
        }
        ?></button>
        </form>
    <?php } ?>
<?php
}
else {
?>
    <p>Your Listing</p>
    <?php if (isset($cartPage)) { ?>
        <form method="post" action="cart.php">
            <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
            <button class="add-cart-btn" name="remove">Remove from Cart</button>
        </form>
    <?php
    }
    else if (isset($wishlistPage)) {
    ?>
        <form method="post" action="wishlist.php">
            <input type="hidden" name="product_id" value="<?php echo $row["id"]; ?>">
            <button class="btn secondary full" name="remove">Remove from Wishlist</button>
        </form>
    <?php } ?>
<?php } ?>
