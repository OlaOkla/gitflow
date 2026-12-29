<?php
$pageTitle = $pageTitle ?? 'GitFlow Academy';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="GitFlow Academy منصة عربية تفاعلية لتعلم Git من الصفر حتى المستوى المتقدم.">
  <title><?= e($pageTitle) ?> | GitFlow Academy</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">G</span><span>GitFlow <b>Academy</b><small>تعلّم. طبّق. أتقن.</small></span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="فتح القائمة" aria-expanded="false">☰</button>
  <nav class="main-nav" id="mainNav">
    <a class="<?= $currentPage==='index.php'?'active':'' ?>" href="index.php">الرئيسية</a>
    <a class="<?= $currentPage==='learn.php'?'active':'' ?>" href="learn.php">التعلّم</a>
    <a class="<?= $currentPage==='lessons.php'?'active':'' ?>" href="lessons.php">المسارات والدروس</a>
    <a class="<?= $currentPage==='lab.php'?'active':'' ?>" href="lab.php">المختبر العملي</a>
    <button class="theme-button" id="themeToggle" type="button" aria-label="تبديل الوضع">◐</button>
  </nav>
</header>
<main class="page-shell">
