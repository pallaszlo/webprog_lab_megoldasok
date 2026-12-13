<?php /* Közös fejléc (kész). Használat: $pageTitle = '...'; require 'partials/header.php'; */ ?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 12px; }
        nav a { margin-right: 14px; }
        table { border-collapse: collapse; width: 100%; margin: 12px 0; }
        th, td { border: 1px solid #bbb; padding: 6px 10px; text-align: left; }
        th { background: #eef; }
        .error { color: #b00020; }
        .field { margin-bottom: 10px; }
        form.inline { display: inline; }
        .warning { background: #fff3cd; border: 1px solid #e0b100; padding: 8px 12px; }
    </style>
</head>
<body>
<nav>
    <a href="list.php">Hallgatók</a>
    <a href="create.php">Új hallgató</a>
    <a href="students_stats.php">Statisztika</a>
    <a href="search.php">Keresés</a>
    <a href="list_oop.php">OOP lista</a>
</nav>
<hr>
<h1><?= htmlspecialchars($pageTitle) ?></h1>
