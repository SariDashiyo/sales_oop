<?php
include "../classes/user.php";

$user = new User;
$user->deleteProduct($_POST['id']);
?>