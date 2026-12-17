<?php
if (!isset($_SESSION["id"])) {
    exit();
}
?>
<header>
    <div class="nav wrap">
        <a href="home.php">
            <img class="site-logo" src="../product images/Logo.png" alt="UniTrade">
        </a>
        <nav>
            <a href="home.php">Home</a>
            <a href="marketplace.php">Marketplace</a>
            <a href="sell.php">Sell Item</a>
            <a href="my-listings.php">My Listings</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="my-orders.php">My Orders</a>
            <a href="received-orders.php">Received Orders</a>
            <a href="cart.php">Cart</a>
        </nav>
        <div class="nav-account">
            <a class="nav-login" href="profile.php"><?php echo htmlspecialchars($_SESSION["username"]); ?></a>
            <a class="nav-login" href="logout.php">Logout</a>
        </div>
    </div>
</header>
