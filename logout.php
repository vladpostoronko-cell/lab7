<?php
require __DIR__ . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php');
}
verifyCsrf();
$_SESSION = [];
session_destroy();
go('login.php');
