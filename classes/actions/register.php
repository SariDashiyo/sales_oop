<?php 
require_once '../classes/user.php';

$user = new User;

$user->register($_POST);

?>