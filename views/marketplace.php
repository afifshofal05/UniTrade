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
        <title>Marketplace | UniTrade</title>
        <link href="../style.css" rel="stylesheet">
    </head>
    <body>
        <?php require __DIR__ . "/header.php"; ?>
        <div class="wrap page-main">
            <div class="page-heading">
                <h1>Explore the marketplace</h1>
                <p>Find affordable study essentials from fellow students.</p>
            </div>
            <div class="filter-bar">
                <input id="searchInput" onkeyup="searchProduct()" placeholder="Search for an item..." type="text">
                <select id="categoryFilter" onchange="searchProduct()">
                    <option value="All">All categories</option>
                    <option>Books</option>
                    <option>Electronics</option>
                    <option>Campus Essentials</option>
                </select>
                <select id="typeFilter" onchange="searchProduct()">
                    <option value="All">All listing types</option>
                    <option>Sell</option>
                    <option>Rent</option>
                    <option>Exchange</option>
                </select>
            </div>
            <div class="results-heading">
                <h2>Available items</h2>
            </div>
            <div class="product-grid" id="allProducts">
                <?php require __DIR__ . "/search.php"; ?>
            </div>
        </div>
        <?php require __DIR__ . "/footer.php"; ?>
        <script src="../js/search.js"></script>
    </body>
</html>
