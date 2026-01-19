<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<!-- ARRAY: $data[title] -- title is the key (pass from dashboard controller) )-->
    <title><?= $title ?></title>

    <style>
        :root{
            --primary:#800000;
            --bg:#f4f6f9;
            --sidebar:#1f1f1f;
            --card:#ffffff;
            --text:#333;
            --muted:#777;
            --radius:10px;
            --shadow:0 6px 15px rgba(0,0,0,0.08);
        }

        *{box-sizing:border-box}

        body{
            margin:0;
            font-family:'Segoe UI',Arial,sans-serif;
            background:var(--bg);
            display:flex;
        }
        /* ===== Input ===== */
        .input{
            width:100%;
            padding:12px;
            border-radius:6px;
            border:1px solid #ccc;
            margin-bottom: 0.5rem;
        }
        .label{
            font-weight:600;
            margin-bottom:6px;
            display:block;
        }
        /* ===== SIDEBAR ===== */
        .sidebar{
            width:240px;
            background:var(--sidebar);
            min-height:100vh;
            padding:20px;
        }

        .logo{
            color:white;
            font-size:22px;
            font-weight:700;
            text-align:center;
            margin-bottom:30px;
        }

        .menu a{
            display:block;
            padding:12px 15px;
            color:#ddd;
            text-decoration:none;
            border-radius:6px;
            margin-bottom:8px;
            font-weight:500;
        }

        .menu a:hover,
        .menu a.active{
            background:var(--primary);
            color:white;
        }

        /* ===== MAIN ===== */
        .main{
            flex:1;
        }

        .header{
            background:white;
            padding:18px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:var(--shadow);
        }

        .header h2{
            margin:0;
            color:var(--primary);
        }

        .logout{
            background:red;
            color:white;
            padding:8px 14px;
            text-decoration:none;
            border-radius:6px;
            font-size:14px;
        }

        .content{
            padding:30px;
        }

        /* ===== CARD ===== */
        .card{
            background:var(--card);
            padding:25px;
            border-radius:var(--radius);
            box-shadow:var(--shadow);
            margin-bottom:25px;
        }

        /* ===== TABLE ===== */
        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            text-align:left;
            padding:14px;
            background:#fafafa;
            color:var(--primary);
            border-bottom:2px solid #eee;
        }

        td{
            padding:14px;
            border-bottom:1px solid #eee;
        }

        tr:hover{background:#f9f9f9}

        /* ===== BUTTONS ===== */
        .btn{
            padding:8px 14px;
            border-radius:6px;
            text-decoration:none;
            font-size:14px;
            font-weight:600;
            color:white;
        }

        .btn-primary{background:green}
        .btn-success{background:#27ae60}
        .btn-danger{background:red}
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">NOVA</div>
    <div class="menu">
        <a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('admin/category') ?>">Categories</a>
        <a href="<?= site_url('admin/product') ?>">Products</a>
        <a href="<?= site_url('admin/order') ?>">Orders</a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="header">
        <h2><?= $title ?? 'Dashboard' ?></h2>
        <a href="<?= site_url('logout') ?>" class="logout">Logout</a>
    </div>

    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>
</div>

</body>
</html>
