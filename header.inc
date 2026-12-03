<?php
require_once __DIR__ . '/db.php';
start_secure_session();

$pageTitle       = $pageTitle ?? 'Chin-su Clinic | Healthcare Technology Careers';
$pageDescription = $pageDescription ?? 'Explore career opportunities at Chin-su Clinic, a digital healthcare technology company developing patient platforms, appointment systems, and health information websites.';
$pageKeywords    = $pageKeywords ?? 'careers, healthcare technology, jobs, Chin-su Clinic';
$pageAuthor      = $pageAuthor ?? 'G01 Team';
$bodyClass       = $bodyClass ?? '';
$inlineStyle     = $inlineStyle ?? '';
$activePage      = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="<?= e($pageAuthor) ?>">
    <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="styles/styles.css?v=2026120406">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg==" crossorigin="anonymous" referrerpolicy="no-referrer">
<?php if ($inlineStyle !== ''): ?>
    <style>
<?= $inlineStyle ?>
    </style>
<?php endif; ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
<?php include __DIR__ . '/nav.inc'; ?>
