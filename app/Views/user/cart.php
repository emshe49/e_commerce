<?= $this->extend('user/layout') ?>
<?= $this->section('content') ?>

<!-- Cart Page Heading -->
<h2 class="cart-page-title">My Cart</h2>

<?php if(empty($cart)): ?>
    <!-- Display message if cart is empty -->
    <p class="cart-empty-msg">Your cart is empty.</p>
<?php else: ?>

<!-- Cart Table -->
<table class="cart-table-unique">
    <tr class="cart-table-header">
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
        <th></th>
    </tr>

    <?php $grand = 0; ?>
    <?php foreach($cart as $key => $c): ?>
    <?php
        // Defensive coding: ensure keys exist
        $id = $c['id'] ?? $key;
        $qty = isset($c['qty']) ? (int) $c['qty'] : 1;
        $price = isset($c['price']) ? (float) $c['price'] : 0.0;
        $total = $price * $qty;
        $grand += $total;
    ?>
    <tr class="cart-table-row">
        <td class="cart-product-name"><?= esc($c['name'] ?? 'Product') ?></td>
        <td class="cart-product-qty"><?= $qty ?></td>
        <td class="cart-product-price">$<?= number_format($price,2) ?></td>
        <td class="cart-product-total">$<?= number_format($total,2) ?></td>
        <td class="cart-product-remove">
            <a href="<?= site_url('user/cart/remove/'.$id) ?>" class="btn-remove">Remove</a>
        </td>
    </tr>
    <?php endforeach ?>
</table>

<!-- Grand Total -->
<h3 class="cart-grand-total">Total: $<?= number_format($grand,2) ?></h3>

<!-- Checkout Button -->
<a href="<?= site_url('user/checkout') ?>" class="btn-checkout">Checkout</a>

<?php endif ?>

<?= $this->endSection() ?>
