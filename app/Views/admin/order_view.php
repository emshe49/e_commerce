<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
        body{font-family:'Segoe UI',Arial,sans-serif;background:#f5f6fa;margin:0;}
        .box{background:white;padding:30px;width:450px;margin:50px auto;border-radius:8px;box-shadow:0 6px 15px rgba(0,0,0,0.08);}
        h2{color:#800000;text-align:center;margin-bottom:25px;}
        p{margin:10px 0;font-weight:600}
        form select{width:100%;padding:12px;margin:10px 0;border-radius:6px;border:1px solid #ddd;}
        button{width:100%;padding:12px;background:#800000;color:white;border:none;border-radius:6px;margin-top:10px;font-weight:600;}
        button:hover{background:#660000;cursor:pointer;}
        a{display:block;text-align:center;margin-top:15px;color:#800000;text-decoration:none;}
    </style>
</head>
<body>
<div class="box">
    <h2><?= $title ?></h2>
    <p><strong>User:</strong> <?= $order['user_email'] ?? $order['user_id'] ?></p>
    <p><strong>Product:</strong> <?= $order['product_name'] ?></p>
    <p><strong>Quantity:</strong> <?= $order['quantity'] ?></p>
    <p><strong>Total Price:</strong> $<?= $order['total_price'] ?></p>
    <p><strong>Status:</strong> <?= $order['status'] ?></p>
    
    <form method="post" action="<?= site_url('admin/order/updateStatus/'.$order['id']) ?>">
        <select name="status" required>
            <option value="pending" <?= strtolower($order['status'])=='pending'?'selected':'' ?>>Pending</option>
            <option value="processing" <?= strtolower($order['status'])=='processing'?'selected':'' ?>>Processing</option>
            <option value="completed" <?= strtolower($order['status'])=='completed'?'selected':'' ?>>Completed</option>
            <option value="cancelled" <?= strtolower($order['status'])=='cancelled'?'selected':'' ?>>Cancelled</option>
        </select>
        <button type="submit">Update Status</button>
    </form>
    <a href="<?= site_url('admin/order') ?>">Back to Orders</a>
</div>
</body>
</html>
