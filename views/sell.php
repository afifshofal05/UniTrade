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
        <title>Sell an Item | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="page-heading">
                <h1><?php
                    if (isset($productId)) {
                        echo "Edit listing";
                    }
                    else {
                        echo "List an item";
                    }
                    ?></h1>
                <p>Fill in the form to save your listing.</p>
            </div>
            <div class="form-layout">
                <form class="form-card" method="post" enctype="multipart/form-data">
                    <h2>Item information</h2>
                    <div class="field">
                        <label for="itemName">Item name</label>
                        <input id="itemName" name="name" value="<?php echo htmlspecialchars($name); ?>" placeholder="e.g. Programming with Python" type="text">
                    </div>
                    <div class="two-fields">
                        <div class="field">
                            <label for="itemCategory">Category</label>
                            <select id="itemCategory" name="category">
                                <option value="">Select category</option>
                                <option <?php
                                    if ($category == "Books") {
                                        echo "selected";
                                    }
                                    ?>>Books</option>
                                <option <?php
                                    if ($category == "Electronics") {
                                        echo "selected";
                                    }
                                    ?>>Electronics</option>
                                <option <?php
                                    if ($category == "Campus Essentials") {
                                        echo "selected";
                                    }
                                    ?>>Campus Essentials</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="itemType">Listing type</label>
                            <select id="itemType" name="type">
                                <option value="">Select type</option>
                                <option <?php
                                    if ($type == "Sell") {
                                        echo "selected";
                                    }
                                    ?>>Sell</option>
                                <option <?php
                                    if ($type == "Rent") {
                                        echo "selected";
                                    }
                                    ?>>Rent</option>
                                <option <?php
                                    if ($type == "Exchange") {
                                        echo "selected";
                                    }
                                    ?>>Exchange</option>
                            </select>
                        </div>
                    </div>
                    <div class="two-fields">
                        <div class="field">
                            <label for="itemPrice">Price (৳)</label>
                            <input id="itemPrice" name="price" value="<?php echo htmlspecialchars($price); ?>" min="0" placeholder="e.g. 500" type="number">
                        </div>
                        <div class="field">
                            <label for="itemCondition">Condition</label>
                            <select id="itemCondition" name="condition">
                                <option value="">Select condition</option>
                                <option <?php
                                    if ($condition == "New") {
                                        echo "selected";
                                    }
                                    ?>>New</option>
                                <option <?php
                                    if ($condition == "Like New") {
                                        echo "selected";
                                    }
                                    ?>>Like New</option>
                                <option <?php
                                    if ($condition == "Good") {
                                        echo "selected";
                                    }
                                    ?>>Good</option>
                                <option <?php
                                    if ($condition == "Used") {
                                        echo "selected";
                                    }
                                    ?>>Used</option>
                            </select>
                        </div>
                    </div>
                    <div class="field">
                        <label for="itemDescription">Description</label>
                        <textarea id="itemDescription" name="description" placeholder="Describe your item..." rows="5"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>
                    <div class="field">
                        <label for="itemImage">Product image (JPG or PNG, max 5 MB)</label>
                        <input id="itemImage" name="image" type="file" accept="image/jpeg,image/png" <?php
                            if (!isset($productId)) {
                                echo "required";
                            }
                            ?>>
                    </div>
                    <button class="btn primary" type="submit"><?php
                        if (isset($productId)) {
                            echo "Update Listing";
                        }
                        else {
                            echo "Save Listing";
                        }
                        ?></button>
                    <p style="color:red;"><?php echo $error; ?></p>
                </form>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
