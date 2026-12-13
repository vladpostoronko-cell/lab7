<?php
require __DIR__ . '/includes/bootstrap.php';
header('Cache-Control: no-store');
go(loggedIn() ? lastPage() : 'login.php');
