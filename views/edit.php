<?php
require_once '../classes/user.php';
$user = new User();

if (isset($_GET['id'])) {
    $product = $user->getProduct($_GET['id']);
} else {
    die('Invalid product ID.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
        <h1 class="text-center text-warning mb-4">
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Product
        </h1>

        <div class="modal-body">
            <form action="../actions/edit.php" method="post">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product_name" class="form-control" value="<?= $product['product_name'] ?>" required autofocus>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Price</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" value="<?= $product['price'] ?>" required>
                        </div> 
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" name="btn_edit" class="btn btn-warning w-100">Edit</button>   
                </div>
            </form>
        </div>
    </div>

    <!-- CDN JS Bootstrap -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>