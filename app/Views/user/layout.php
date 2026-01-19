<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= esc($title) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Stylesheets -->
<link rel="stylesheet" href="<?= base_url('assets/css/shop.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/links.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/product-details.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/cart.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/checkout.css') ?>">

</head>
<body>

<?= view('user/partials/navbar') ?>

<main class="container">
    <?= $this->renderSection('content') ?>
</main>

<?= view('user/partials/footer') ?>

</body>
</html>
