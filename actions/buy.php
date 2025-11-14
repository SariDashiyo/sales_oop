<?php
require_once '../classes/user.php';
$user = new User();

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $qty = $_POST['quantity'];

    $p = $user->getProduct($id);

    if ($p && $qty > 0 && $qty <= $p['quantity']) {
        $newQty = $p['quantity'] - $qty;
        $user->updateQuantity($id, $newQty);
    }

    header('Location: ../views/dashboard.php');
    exit;
}
?>