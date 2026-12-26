<?php
$layout  = $layout ?? 'public';
$sidebar = in_array($layout, ['admin', 'committee'], true);
?>
<!doctype html>
<html lang="fil">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusMatch - <?= esc($title) ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/app.css') ?>">
    <link rel="icon" type="image/png" href="<?= base_url('uploads/CampusMatch_Logo.png?v=2') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('uploads/CampusMatch_Logo.png?v=2') ?>">
</head>

<body class="layout-<?= esc($layout) ?>">
    <?php if ($sidebar): ?>
        <div class="mobilebar">
            <a class="cm-brand" href="<?= site_url('/') ?>">
                <img style="height: 45px; width: 45px; border-radius: 10px;" src="<?= base_url('uploads/CampusMatch_Logo.png') ?>" alt="CampusMatch logo" class="cm-brand-icon">
                <span class="cm-brand-text">Campus<span>Match</span></span>
            </a>
            <button type="button" class="menu-btn" aria-controls="sidebar" aria-expanded="false" onclick="this.setAttribute('aria-expanded', document.body.classList.toggle('menu-open'))">&#9776; Menu</button>
        </div>

        <div class="sidebar-backdrop" onclick="document.body.classList.remove('menu-open')"></div>

        <aside class="sidebar" id="sidebar">
            <a class="cm-brand" href="<?= site_url('/') ?>">
                <img style="height: 50px; width: 50px; border-radius: 10px;" src="<?= base_url('uploads/CampusMatch_Logo1.png') ?>" alt="CampusMatch logo" class="cm-brand-icon">
                <span class="cm-brand-text">Campus<span>Match</span></span>
            </a>
            <span class="sidebar-role"><?= $layout === 'admin' ? 'Admin Panel' : 'Committee' ?></span>

            <?php if ($layout === 'admin'): ?>
                <nav aria-label="Admin navigation">
                    <?php foreach (['events', 'sports', 'teams', 'matches', 'committees', 'results'] as $link): ?>
                        <a href="<?= site_url("admin/$link") ?>" <?= url_is("admin/$link*") ? 'class="active" aria-current="page"' : '' ?>><?= ucfirst($link) ?></a>
                    <?php endforeach ?>
                </nav>
                <div class="sidebar-footer">
                    <a class="sidebar-link-public" href="<?= site_url('/') ?>">Public Scoreboard</a>
                    <form method="post" action="<?= site_url('admin/logout') ?>"><?= csrf_field() ?><button type="submit">Logout</button></form>
                </div>
            <?php else: ?>
                <div class="who">
                    <strong><?= esc($me->sport ?? '') ?></strong>
                    <span><?= esc($me->name ?? '') ?></span>
                </div>
                <nav aria-label="Committee navigation">
                    <a href="#medals" onclick="document.body.classList.remove('menu-open')">Medals</a>
                    <a href="#winners" onclick="document.body.classList.remove('menu-open')">Match winners</a>
                </nav>
                <div class="sidebar-footer">
                    <a class="sidebar-link-public" href="<?= site_url('/') ?>">Public Scoreboard</a>
                    <form method="post" action="<?= site_url('committee/logout') ?>"><?= csrf_field() ?><button type="submit">Logout</button></form>
                </div>
            <?php endif ?>
        </aside>
    <?php elseif ($layout !== 'auth'): ?>
        <header class="topbar">
            <div class="topbar-inner">
                <a class="cm-brand" href="<?= site_url('/') ?>">
                    <img style="height: 45px; width: 45px; border-radius: 10px;" src="<?= base_url('uploads/CampusMatch_Logo.png') ?>" alt="CampusMatch logo" class="cm-brand-icon">
                    <span class="cm-brand-text">Campus<span>Match</span></span>
                </a>
                <nav class="topbar-nav" aria-label="Public navigation">
                    <a href="#standings">Standings</a>
                    <a href="#matches">Matches</a>
                    <a class="topbar-cta" href="<?= site_url('login') ?>">Sign in</a>
                </nav>
            </div>
        </header>
    <?php endif ?>

    <main class="content">