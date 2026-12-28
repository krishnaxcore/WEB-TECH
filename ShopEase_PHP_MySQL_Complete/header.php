<?php
require_once __DIR__ . '/config/functions.php';
$pageTitle = $pageTitle ?? 'ShopEase';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | ShopEase</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>
    <header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">s.</span><span>shop<span
                    class="brand-light">ease</span></span></a>
        <button class="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
        <nav class="nav-links"><a class="<?= $activePage==='home'?'active':'' ?>" href="index.php">Home</a><a
                class="<?= $activePage==='shop'?'active':'' ?>" href="products.php">Shop</a><a href="about.php">Our
                Story</a><a class="<?= $activePage==='contact'?'active':'' ?>" href="contact.php">Contact</a></nav>
        <div class="header-actions"><a class="cart-link" href="products.php#cart-area">Bag <span
                    class="cart-count">0</span></a><button class="theme-toggle" aria-label="Toggle dark mode"
                title="Toggle dark mode">☾</button></div>
    </header>