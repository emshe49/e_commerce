<?= $this->extend('admin/layout') ?> 
<!-- Extends the main admin layout -->

<?= $this->section('content') ?> 
<!-- Starts the content section -->

<div class="card" style="max-width:500px;margin:auto">
    <!-- Card container centered with max width -->

    <h3 style="margin-bottom:20px">
        <!-- Show heading based on add or edit mode -->
        <?= isset($category) ? 'Edit Category' : 'Add New Category' ?>
    </h3>

    <!-- Category form -->
     <!-- Form action changes based on add or edit -->
    <form method="post"
          action="<?= isset($category)
            ? site_url('admin/category/update/'.$category['id']) 
            : site_url('admin/category/store') ?>">

        <div style="margin-bottom:15px">
            <!-- Category name label -->
            <label style="font-weight:600;display:block;margin-bottom:6px">
                Category Name
            </label>

            <!-- Category name input field -->
             <!-- Fill value when editing  : value=$category['name']-->
            <input type="text"
                   name="name"
                   placeholder="Enter category name"
                   
                   value="<?= $category['name'] ?? '' ?>"
                   required
                   class="input">
        </div>

        <div style="display:flex;gap:10px">
            <!-- Submit button -->
            <button type="submit" class="btn btn-success" style="flex:1">
                <?= isset($category) ? 'Update Category' : 'Add Category' ?>
            </button>

            <!-- Cancel button -->
            <a href="<?= site_url('admin/category') ?>"
               class="btn btn-danger"
               style="flex:1;text-align:center">
                Cancel
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?> 
<!-- Ends the content section -->




<!--<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <style>
        body{
            font-family: 'Segoe UI', Arial, sans-serif;
            background:#f1f3f6;
            margin:0;
            padding:0;
        }

        header{
            background:#7b1e1e; /* refined maroon */
            color:white;
            padding:18px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        header h1{
            margin:0;
            font-size:22px;
        }

        header a{
            color:#fff;
            text-decoration:none;
            margin-left:15px;
            font-size:14px;
            opacity:0.9;
        }

        header a:hover{
            opacity:1;
            text-decoration:underline;
        }

        .container{
            max-width:420px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .container h2{
            margin-bottom:20px;
            font-size:20px;
            color:#333;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            color:#555;
        }

        input{
            width:100%;
            padding:12px;
            border-radius:6px;
            border:1px solid #ccc;
            font-size:14px;
            transition:0.2s;
        }

        input:focus{
            outline:none;
            border-color:#7b1e1e;
            box-shadow:0 0 0 2px rgba(123,30,30,0.15);
        }

        button{
            margin-top:20px;
            width:100%;
            padding:12px;
            background:#7b1e1e;
            color:white;
            border:none;
            border-radius:6px;
            font-size:15px;
            cursor:pointer;
            transition:0.2s;
        }

        button:hover{
            background:#641616;
        }
    </style>
</head>
<body>

<header>
    <h1><?= $title ?></h1>
    <div>
        <a href="<?= site_url('admin/category') ?>">Categories</a>
        <a href="<?= site_url('admin/dashboard') ?>">Dashboard</a>
    </div>
</header>

<div class="container">
    <h2><?= isset($category) ? 'Edit Category' : 'Add New Category' ?></h2>

    <form method="post"
          action="<?= isset($category)
            ? site_url('admin/category/update/'.$category['id'])
            : site_url('admin/category/store') ?>">

        <label>Category Name</label>
        <input type="text"
               name="name"
               placeholder="Enter category name"
               value="<?= $category['name'] ?? '' ?>"
               required>

        <button type="submit">
            <?= isset($category) ? 'Update Category' : 'Create Category' ?>
        </button>
    </form>
</div>

</body>
</html>-->
