<?= $this->extend('user/layout') ?>
<?= $this->section('content') ?>

<section class="products">
    <h2>All Products</h2>

    <div class="product-grid">
        <?php foreach($products as $p): ?>
        <div class="product-card">
            <img src="<?= base_url('uploads/'.$p['image']) ?>">
            <h3><?= esc($p['name']) ?></h3>
            <p class="price">$<?= number_format($p['price'],2) ?></p>

            <a href="<?= site_url('user/product/'.$p['id']) ?>" class="view-link">
                View Details <span class="icon">→</span>
            </a>

            <form method="post" action="<?= site_url('user/cart/add') ?>">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <button>Add to Cart</button>
            </form>
        </div>
        <?php endforeach ?>
    </div>
</section>

<?= $this->endSection() ?>
