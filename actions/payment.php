<?php
require_once '../classes/user.php';
$user = new User();

if (isset($_POST['id'], $_POST['quantity'], $_POST['payment'])) {
    
    $id = (int)$_POST['id'];
    $qty = (int)$_POST['quantity'];
    $payment = (float)$_POST['payment'];

    $product = $user->getProduct($id);

    if (!$product) die('Invalid product.');

    $total = $product['price'] * $qty;

    if ($payment < $total) {
        die('Insufficient payment amount.');
    }

    $newQty = $product['quantity'] - $qty;
    $user->updateQuantity($id, $newQty);

    header('Location: ../views/dashboard.php');
    exit;

} else {
    header('Location: ../views/dashboard.php');
    exit;
}
?>