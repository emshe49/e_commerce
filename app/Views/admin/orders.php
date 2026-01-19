<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<h2><?= $title ?></h2>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User Email</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Status</th>
                <th>Payment Proof</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['user_email'] ?></td>
                <td><?= $o['product_name'] ?? 'N/A' ?></td>
                <td><?= $o['quantity'] ?? 0 ?></td>
                <td>$<?= $o['total_price'] ?></td>
                <td><?= $o['status'] ?></td>
                <td><?= $o['payment_proof'] ?? 'N/A' ?></td>
                <td>
                    <a href="<?= site_url('admin/order/view/'.$o['id']) ?>" class="btn btn-primary">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
