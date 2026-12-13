<?php
require __DIR__ . '/includes/bootstrap.php';
requireLogin();
rememberPage('a.php');
header('Cache-Control: no-store');
$pages = ['main', 'about', 'history', 'Infrastructure', 'cult'];
$page = param($_GET, 'page', 'main');
if (!in_array($page, $pages, true)) { $page = 'main'; }
include ROOT . '/layouts/lab1/' . $page . '.inc.php';
