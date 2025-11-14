<?php
require_once '../classes/user.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = new User();
    $user->addProduct($_POST);
} else {
    header('Location: ../views/dashboard.php');
    exit;
}

?>