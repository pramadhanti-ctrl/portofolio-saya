<?php
require_once 'config.php';

// Ambil parameter page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Validasi halaman yang tersedia
$allowedPages = ['home', 'about', 'services', 'projects', 'contact'];
if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

// Set title per halaman
$pageTitles = [
    'home' => 'Home - ' . SITE_NAME,
    'about' => 'About Me - ' . SITE_NAME,
    'services' => 'Services - ' . SITE_NAME,
    'projects' => 'Projects - ' . SITE_NAME,
    'contact' => 'Contact - ' . SITE_NAME
];
$pageTitle = $pageTitles[$page];

// Include header
include 'includes/header.php';

// Include konten halaman
include "pages/{$page}.php";

// Include footer
include 'includes/footer.php';
?>