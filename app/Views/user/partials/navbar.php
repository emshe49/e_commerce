<header class="navbar">
    <div class="logo">NOVA<span>Shop</span></div>

    <form method="get" action="<?= site_url('user/search') ?>" class="search-box">
        <input type="text" name="q" placeholder="Search by product or category">
    </form>

    <nav>
        <a href="<?= site_url('user/home') ?>">Home</a>
        <a href="<?= site_url('user/Allproducts') ?>">All Products</a>
        <a href="<?= site_url('user/cart') ?>">Cart</a>
        <a href="<?= site_url('logout') ?>">Logout</a>
    </nav>
</header>
