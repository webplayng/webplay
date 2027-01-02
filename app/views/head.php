<!DOCTYPE html>
<html lang="en" data-currency="<?= currency() ?>">
<head>
<meta charset="utf-8">
<?php if (!empty($base)): ?>
<base href="<?= e($base) ?>">
<?php endif ?>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<?php if (!empty($description)): ?>
<meta name="description" content="<?= e($description) ?>">
<?php endif ?>
<?php if (!empty($noindex)): ?>
<meta name="robots" content="noindex">
<?php endif ?>
<meta name="theme-color" content="#ffffff">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="icon" href="favicon.ico" sizes="32x32">
<link rel="apple-touch-icon" href="<?= asset('img/app-icon.png') ?>">
<link rel="preload" href="assets/fonts/jakarta.woff2" as="font" type="font/woff2" crossorigin>
<script src="<?= asset('js/theme.js') ?>"></script>
<link rel="stylesheet" href="<?= asset('css/site.css') ?>">
<script src="<?= asset('js/site.js') ?>" defer></script>
</head>
