<?php
require __DIR__ . '/users/users.php';

if (!isset($_POST['id'])) {
    header("Location: index.php");
    exit;
}

$userId = $_POST['id'];
deleteUser($userId);

header("Location: index.php");
exit;
