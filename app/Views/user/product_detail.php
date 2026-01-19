<?= $this->extend('user/layout') ?>
<?= $this->section('content') ?>


<section class="pd-card">
    <div class="pd-card-inner">
        <!-- Left: Image -->
        <div class="pd-image-wrap">
            <img src="<?= base_url('uploads/'.$product['image']) ?>" class="pd-image">
        </div>

        <!-- Right: Details -->
        <div class="pd-info-wrap">
            <h2 class="pd-title"><?= esc($product['name']) ?></h2>
            <p class="pd-price">Price: $<?= number_format($product['price'],2) ?></p>
            <p class="pd-description"><?= esc($product['description'] ?? 'Premium quality product') ?></p>

            <span class="pd-stock <?= $product['stock'] > 0 ? 'pd-in-stock' : 'pd-out-stock' ?>">
                <?= $product['stock'] > 0 ? 'In Stock' : 'Out of Stock' ?>
            </span>

            <form method="post" action="<?= site_url('user/cart/add') ?>" class="pd-cart-form">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <button class="pd-cart-btn" <?= $product['stock'] <= 0 ? 'disabled' : '' ?>>
                    <?= $product['stock'] <= 0 ? 'Out of Stock' : 'Add to Cart' ?>
                </button>
            </form>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
