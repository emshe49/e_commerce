<footer class="footer">
    <div class="footer-container">

        <!-- BRAND -->
        <div class="footer-col">
            <h3 class="footer-logo">NOVA<span>Shop</span></h3>
            <p>
                NOVA Shop is a modern e-commerce platform offering quality products,
                smooth shopping experience, and secure checkout.
            </p>
        </div>

        <!-- QUICK LINKS -->
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="<?= site_url('user/home') ?>">Home</a></li>
                <li><a href="<?= site_url('user/cart') ?>">Cart</a></li>
                <li><a href="#">My Orders</a></li>
                <li><a href="<?= site_url('logout') ?>">Logout</a></li>
            </ul>
        </div>

        <!-- CONTACT -->
        <div class="footer-col">
            <h4>Contact</h4>
            <p>Email:</p>
            <a class="footer-email" href="mailto:aimanmalikaman@gmail.com">
                aimanmalikaman@gmail.com
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© <?= date('Y') ?> NOVA Shop. All rights reserved.</p>
    </div>
</footer>
