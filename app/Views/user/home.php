<?= $this->extend('user/layout') ?>
<?= $this->section('content') ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>Smart Gear for <span>Smart Minds</span></h1>
        <p>Discover premium products designed for modern lifestyle</p>
        <a href="<?= site_url('user/Allproducts') ?>" class="btn-primary">Shop Now</a>
    </div>
    <div class="hero-image">
        
    </div>
</section>

<!-- CATEGORIES -->
<section class="categories">
    <h2>Browse Categories</h2>
    <div class="category-grid">
        <?php foreach ($categories as $cat): ?>
            <a href="<?= site_url('user/home?category='.$cat['id']) ?>" class="category-card">
                <?= esc($cat['name']) ?>
            </a>
        <?php endforeach ?>
    </div>
</section>

<!-- NEW PRODUCTS -->
<?php if (!empty($newProducts)): ?>
<section class="products">
    <h2>New Products</h2>
    <div class="product-grid">
        <?php foreach ($newProducts as $p): ?>
            <div class="product-card">
                <span class="badge">NEW</span>
                <img src="<?= base_url('uploads/'.$p['image']) ?>">
                <h3><?= esc($p['name']) ?></h3>
                <p class="price">$<?= number_format($p['price'], 2) ?></p>

                <form method="post" action="<?= site_url('user/cart/add') ?>">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button>Add to Cart</button>
                </form>
            </div>
        <?php endforeach ?>
    </div>
</section>
<?php endif ?>

<!-- ALL PRODUCTS (LIMITED TO 6) -->
<section class="products">

    <!-- HEADER WITH SEE MORE -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px">
        <h2>All Products</h2>
        <a href="<?= site_url('user/Allproducts') ?>" class="btn-primary">See More</a>
    </div>

    <div class="product-grid">
        <!-- LIMIT TO 6 PRODUCTS (homeProducts  from Home Controller) -->
        <?php foreach ($homeProducts as $p): ?>
            <div class="product-card">
                <img src="<?= base_url('uploads/'.$p['image']) ?>">
                <h3><?= esc($p['name']) ?></h3>
                <p class="price">$<?= number_format($p['price'], 2) ?></p>

                <form method="post" action="<?= site_url('user/cart/add') ?>">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button>Add to Cart</button>
                </form>
            </div>
        <?php endforeach ?>
    </div>

</section>

<?= $this->endSection() ?>
