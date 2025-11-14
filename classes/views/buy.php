<?php
require_once '../classes/user.php';
$user = new User();

$id = isset($_GET['id']) ? $_GET['id'] : null;
if ($id) {
    $product = $user->getProduct($id);
} else {
    die('Invalid product ID.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Product</title>
    <!-- CDN CSS Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- CDN Font Awesome -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <!-- navbar -->
    <nav class="navbar navbar-expand navbar-light" style="margin-bottom: 80px;">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="dashboard.php" class="navbar-brand">
                <i class="fa-solid fa-house fs-2 text-dark"></i>
            </a>
            <form action="../actions/logout.php" method="post" class="d-flex align-items-center">
                <button type="submit" class="text-danger bg-transparent border-0 fs-5">
                    <i class="fa-solid fa-user-xmark fs-2"></i>
                </button>
            </form>
        </div>
    </nav> <!-- navbar end -->

    <div class="container w-25">
        <h1 class="text-center text-success mb-4">
            <i class="fa-solid fa-cash-register"></i>
            Buy Product
        </h1>

        <form action="../views/payment.php" method="post" class="card border-0 p-2">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="mb-3">
                <label for="product_name" class="form-label text-secondary">Product Name</label>
                <div class="fs-2 fw-bold"><?= $product['product_name'] ?></div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label for="price" class="form-label text-secondary">Price</label>
                    <div class="h3 m-0">$ <?= $product['price'] ?></div>
                </div>
                <div class="col-6">
                    <label for="" class="form-label text-secondary">Stocks Left</label>
                    <div class="h3 m-0"><?= $product['quantity'] ?></div>
                </div>
            </div>

            <div class="mb-4">
                <label for="qty" class="form-label text-secondary">Buy Quantity</label>
                <input 
                    type="number"
                    id="qty"
                    name="quantity"
                    class="form-control w-50 mx-auto text-center"
                    min="1"
                    max="<?= $product['quantity'] ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-success w-100">Pay</button>
        </form>
    </div>

    <!-- CDN JS Bootstrap -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>