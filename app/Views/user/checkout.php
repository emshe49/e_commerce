<?= $this->extend('user/layout') ?>
<?= $this->section('content') ?>

<!-- Success Popup -->
<?php if(session()->getFlashdata('success')): ?>
<div class="nova-popup-success">
    <p><?= session()->getFlashdata('success') ?></p>
</div>
<script>
    setTimeout(() => document.querySelector('.nova-popup-success').style.display='none', 5000);
</script>
<?php endif; ?>

<div class="nova-checkout-steps">
    Cart › <strong>Checkout</strong> › Confirmation
</div>

<div class="nova-checkout-wrapper">

    <!-- LEFT: Shipping & Payment -->
    <div class="nova-checkout-left">
        <h2>Shipping & Payment</h2>

        <form method="post" action="<?= site_url('user/checkout/place-order') ?>" enctype="multipart/form-data">

            <div class="nova-box">
                <h4>Contact & Shipping</h4>

                <label>Email:</label>
                <input type="email" name="email" value="<?= esc($user['email'] ?? '') ?>" required>

                <label>Address:</label>
                <textarea name="address" required><?= esc($user['address'] ?? '') ?></textarea>

                <p><strong>Shipping:</strong> Standard Shipping ($0.00)</p>
            </div>

            <h3>Payment Options</h3>

            <div class="nova-payment-option">
                <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery
            </div>

            <div class="nova-payment-option">
                <input type="radio" name="payment_method" value="bank"> Bank Transfer
            </div>

            <div class="nova-bank-box">
                <p><strong>Bank Name:</strong> University Central Bank</p>
                <p><strong>Account Title:</strong> NOVA Official</p>
                <p><strong>Account #:</strong> 0042 1890 5567 2201</p>
                <p><strong>IBAN:</strong> US89 3704 0044 0532 0130 00</p>

                <div class="nova-upload-box">
                    <p>Upload Transaction Screenshot (Optional)</p>
                    <input type="file" name="transaction_screenshot">
                    <?php if(isset($user['transaction_screenshot'])): ?>
                        <p>Previously uploaded: <a href="<?= base_url('writable/uploads/'.$user['transaction_screenshot']) ?>" target="_blank">View</a></p>
                    <?php endif; ?>
                </div>
            </div>

            <button class="nova-btn-primary" type="submit">Place Order</button>

        </form>
    </div>

    <!-- RIGHT: Order Summary -->
    <div class="nova-checkout-right">
        <h3>Order Summary</h3>

        <?php 
        $subtotal = 0;
        $cart = session()->get('cart') ?? [];
        foreach($cart as $item):
            $price = $item['price'] ?? 0;
            $qty   = $item['qty'] ?? 1;
            $subtotal += $price * $qty;
        ?>
        <div class="nova-summary-item">
            <img src="<?= base_url('uploads/'.$item['image']) ?>" class="nova-summary-img">
            <span><?= esc($item['name']) ?> (x<?= $qty ?>)</span>
            <span>$<?= number_format($price*$qty,2) ?></span>
        </div>
        <?php endforeach; ?>

        <hr>
        <div class="nova-summary-item">
            <span>Subtotal</span>
            <span>$<?= number_format($subtotal,2) ?></span>
        </div>
        <div class="nova-summary-item">
            <span>Tax</span>
            <span>$<?= number_format($subtotal*0.08,2) ?></span>
        </div>
        <div class="nova-summary-total">
            <span>Total</span>
            <span>$<?= number_format($subtotal*1.08,2) ?></span>
        </div>

    </div>

</div>

<?= $this->endSection() ?>