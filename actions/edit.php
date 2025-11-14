<?php
require_once '../classes/user.php';

$user = new User();

if (isset($_POST['btn_edit'])) {
    $user->updateProduct($_POST);
    header("Location: ../views/dashboard.php");
    exit;
}

?>