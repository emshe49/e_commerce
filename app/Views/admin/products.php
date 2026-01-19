<!--<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <style>
    :root{
        --primary:#800000;   /* maroon */
        --bg:#f5f6fa;
        --card:#ffffff;
        --text:#333;
        --muted:#777;
        --success:#2ecc71;
        --danger:#e74c3c;
        --shadow:0 4px 10px rgba(0,0,0,0.08);
        --radius:8px;
    }

    *{
        box-sizing:border-box;
    }

    body{
        font-family: 'Segoe UI', Arial, sans-serif;
        background:var(--bg);
        margin:0;
        color:var(--text);
    }

    header{
        background:var(--primary);
        color:white;
        padding:20px 30px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }

    header h2{
        margin:0;
        font-weight:600;
    }

    .dashboard{
        background:white;
        color:var(--primary);
        padding:8px 16px;
        border-radius:6px;
        text-decoration:none;
        font-weight:600;
        transition:0.3s;
    }

    .dashboard:hover{
        background:#f1f1f1;
    }

    .container{
        padding:30px;
    }
    .add_product{
        display:inline-block;
        padding:10px 18px;
        border-radius:6px;
        color:white;
         background:black;
        text-decoration:none;
        font-weight:600;
        margin-bottom:20px;
        transition:0.3s;
    }
    /* Add Product button */
    .btn{
        display:inline-block;
        padding:10px 18px;
        border-radius:6px;
        color:white;
        text-decoration:none;
        font-weight:600;
        margin-bottom:20px;
        transition:0.3s;
    }

    .btn:hover{
        transform:translateY(-1px);
        opacity:0.9;
    }

    .btn1{
        background:var(--success);
    }

    .btn2{
        background:var(--danger);
    }

    /* Table card */
    table{
        width:100%;
        border-collapse:collapse;
        background:var(--card);
        box-shadow:var(--shadow);
        border-radius:var(--radius);
        overflow:hidden;
    }

    th{
        background:#fafafa;
        color:var(--primary);
        text-align:left;
        padding:15px;
        font-size:14px;
        text-transform:uppercase;
        border-bottom:2px solid #eee;
    }

    td{
        padding:15px;
        border-bottom:1px solid #eee;
        font-size:14px;
    }

    tr:last-child td{
        border-bottom:none;
    }

    tr:hover{
        background:#f9f9f9;
    }

    /* Action buttons inside table */
    td .btn{
        padding:6px 12px;
        font-size:13px;
        margin-right:5px;
    }

    /* Flash message */
    .success-msg{
        background:#eafaf1;
        color:#2c7a4b;
        padding:12px 18px;
        border-left:4px solid var(--success);
        margin-bottom:20px;
        border-radius:6px;
    }

    /* Responsive */
    @media(max-width:768px){
        table, thead, tbody, th, td, tr{
            display:block;
        }
        th{
            display:none;
        }
        td{
            display:flex;
            justify-content:space-between;
            padding:12px 15px;
        }
        td::before{
            content:attr(data-label);
            font-weight:600;
            color:var(--muted);
        }
    }
</style>

</head>
<body>

<header>
    <h2>Products</h2>
    <a href="<?= site_url('admin/dashboard') ?>" class="dashboard">Dashboard</a>
</header>

<div class="container">
    <a href="<?= site_url('admin/product/create') ?>" class="add_product">Add Product</a>

    <?php if(session()->getFlashdata('success')): ?>
        <p style="color:green"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>

        <?php foreach($products as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><?= $p['category'] ?></td>
            <td><?= $p['price'] ?></td>
            <td><?= $p['stock'] ?></td>
            <td>
                <a class="btn btn1" href="<?= site_url('admin/product/edit/'.$p['id']) ?>">Edit</a>
                <a class="btn btn2" href="<?= site_url('admin/product/delete/'.$p['id']) ?>"
                   onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
        -->

<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <h3><?= $title ?></h3>
    <a href="<?= site_url('admin/product/create') ?>" class="btn" style="background:maroon;">+ Add Product</a>
</div>

<?php if(session()->getFlashdata('success')): ?>
    <p style="color:green"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<table style="width:100%;border-collapse:collapse;background:white;">
    <tr style="background:maroon;color:white;">
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Action</th>
    </tr>
    <?php foreach($products as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td>
            <?php if($p['image']): ?>
                <img src="<?= base_url('uploads/'.$p['image']) ?>" 
                     style="max-width:60px;border-radius:4px;border:1px solid #ccc;">
            <?php else: ?> N/A <?php endif; ?>
        </td>
        <td><?= esc($p['name']) ?></td>
        <td><?= esc($p['category']) ?></td>
        <td>$<?= $p['price'] ?></td>
        <td><?= $p['stock'] ?></td>
        <td>
            <a href="<?= site_url('admin/product/edit/'.$p['id']) ?>" class="btn" style="background:green;">Edit</a>
            <a href="<?= site_url('admin/product/delete/'.$p['id']) ?>" class="btn" style="background:red;"
               onclick="return confirm('Delete this product?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>


























