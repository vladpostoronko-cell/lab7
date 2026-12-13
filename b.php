<?php
require __DIR__ . '/includes/bootstrap.php';
requireLogin();
rememberPage('b.php');
header('Cache-Control: no-store');
$pages = ['index', 'catalog', 'booking', 'contacts', 'email'];
$page = param($_GET, 'page', 'index');
if (!in_array($page, $pages, true)) { $page = 'index'; }
include ROOT . '/layouts/lab2/' . $page . '.inc.php';
