<?php
// Shared page header. Set $pageTitle before including this file.
$pageTitle = $pageTitle ?? 'Halit Momunjan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <a href="index.php" class="logo">hm.</a>
        <nav>
            <a href="#now">now</a>
            <a href="#about">about</a>
            <a href="#work">work</a>
            <a href="#experience">experience</a>
            <a href="#contact">contact</a>
        </nav>
    </header>
    <main>
