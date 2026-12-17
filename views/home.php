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
        <title>Home | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="main">
            <div class="wrap main-layout">
                <div>
                    MADE FOR CAMPUS LIFE
                    <h1>
                        Your campus.
                        <br>
                        Your
                        <span class="main-highlight">marketplace.</span>
                    </h1>
                    <p>Buy, sell, rent or exchange textbooks, calculators, electronics and more with students around you.</p>
                    <div class="main-actions">
                        <a class="btn" href="marketplace.php">Explore Marketplace</a>
                        <a class="btn outline-white" href="sell.php">+ List an Item</a>
                    </div>
                    <div class="main-note">
                        Affordable finds | Student community | Easy to use
                    </div>
                </div>
                <div class="main-art">
                    <img src="../product images/CampusHero.png" alt="Books, laptop, headphones and campus essentials">
                </div>
            </div>
        </div>
        <div class="wrap">
            <div class="section-heading">
                <div>
                    START EXPLORING
                    <h2>Shop by category</h2>
                    <p>Everything students need, all in one place.</p>
                </div>
            </div>
            <div class="categories">
                <a href="category.php?category=Books">
                    <img alt="Books" class="category-photo" src="../product images/Books.jpg">
                    <b>Books</b>
                    <small>Textbooks & notes</small>
                </a>
                <a href="category.php?category=Electronics">
                    <img alt="Electronics" class="category-photo" src="../product images/Electronics.jpg">
                    <b>Electronics</b>
                    <small>Tech & accessories</small>
                </a>
                <a href="category.php?category=Campus%20Essentials">
                    <img alt="Campus Essentials" class="category-photo" src="../product images/Supplies.png">
                    <b>Campus Essentials</b>
                    <small>Calculators, bags & supplies</small>
                </a>
            </div>
            <div class="section-heading space-top">
                <div>
                    <h2>Featured listings</h2>
                    <p>Explore items available in our marketplace.</p>
                </div>
                <a class="text-link" href="marketplace.php">View all items</a>
            </div>
            <div class="product-grid">
                <?php require __DIR__ . "/search.php"; ?>
            </div>
            <div class="banner">
                <div>
                    <h2>Have something to sell?</h2>
                    <p>Give your unused study essentials a new home.</p>
                </div>
                <a class="btn" href="sell.php">Create a Listing</a>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
    </body>
</html>
