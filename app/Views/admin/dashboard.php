<!-- <!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>

        * { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }

        body { background:#f4f4f4; }

        header {
            background: maroon;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 { font-size: 24px; }

        header a {
            color:white; 
            text-decoration:none; 
            background:#800000;
            padding:8px 15px;
            border-radius:5px;
            font-weight:bold;
        }

        header a:hover { background:#660000; }

        .container {
            padding: 30px 40px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            width: 280px;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover { transform: translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.15); }

        .card h2 { margin-bottom:15px; color:maroon; font-size:20px; }
        .card p { flex-grow: 1; margin-bottom: 20px; font-size:14px; color:#555; }

        .card a {
            padding:10px 20px;
            background:maroon;
            color:white;
            border-radius:5px;
            text-decoration:none;
            font-weight:bold;
            text-align:center;
            transition: background 0.3s;
        }

        .card a:hover { background:#800000; }

        /* Responsive */
        @media(max-width: 900px) {
            .container { justify-content: center; }
        }

        @media(max-width: 600px) {
            .card { width: 90%; }
        }
    </style>
</head>
<body>
<header>
    <h1>NOVA Admin Dashboard</h1>
    <a href="<?= site_url('logout') ?>">Logout</a>
</header>

<div class="container">
    <div class="card">
        <h2>Manage Categories</h2>
        <p>View, add, edit, or delete product categories.</p>
        <a href="<?= site_url('admin/category') ?>">Go to Categories</a>
    </div>
    <div class="card">
        <h2>Manage Products</h2>
        <p>Add new products, update details, or remove products.</p>
        <a href="<?= site_url('admin/product') ?>">Go to Products</a>
    </div>
    <div class="card">
        <h2>View Orders</h2>
        <p>Check customer orders and manage order status.</p>
        <a href="<?= site_url('admin/order') ?>">Go to Orders</a>
    </div>
</div>
</body>
</html>
-->
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="card">
    <h3>Welcome to NOVA Admin Panel</h3>
    <p>Manage your store from here.</p>
</div>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">

    <div class="card">
        <h4>Categories</h4>
        <a href="<?= site_url('admin/category') ?>" class="btn btn-primary">Manage</a>
    </div>

    <div class="card">
        <h4>Products</h4>
        <a href="<?= site_url('admin/product') ?>" class="btn btn-primary">Manage</a>
    </div>

    <div class="card">
        <h4>Orders</h4>
        <a href="<?= site_url('admin/order') ?>" class="btn btn-primary">View</a>
    </div>

</div>

<?= $this->endSection() ?>
