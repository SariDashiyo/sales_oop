<?php 
require_once '../classes/user.php';

$user = new User;

$user->login($_POST);

?>