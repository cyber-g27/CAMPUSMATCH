<!doctype html>
<html lang="fil">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CampusMatch - <?= esc($title) ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('uploads/CampusMatch_Logo1.png?v=2') ?>">
    <link rel="shortcut icon" type="image/png" href="<?= base_url('//uploads/CampusMatch_Logo1.png?v=2') ?>">

    <style>
        * {
            box-sizing: border-box
        }

        body {
            font-family: system-ui, sans-serif;
            max-width: 960px;
            margin: auto;
            padding: 0 16px 32px;
            background: #f4f6fa;
            color: #1c2333
        }

        header {
            background: #14306b;
            color: #fff;
            margin: 0 -16px 16px;
            padding: 12px 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px 16px;
            align-items: center
        }

        header a {
            color: #fff;
            text-decoration: none
        }

        header strong {
            margin-right: auto;
            font-size: 1.2rem
        }

        h1 {
            font-size: 1.5rem
        }

        h2 {
            font-size: 1.15rem;
            margin-top: 28px
        }

        label {
            display: block;
            margin: 10px 0;
            font-weight: 600
        }

        input,
        select {
            display: block;
            padding: 8px;
            width: 100%;
            max-width: 340px;
            border: 1px solid #b9c1d3;
            border-radius: 6px;
            font: inherit;
            background: #fff;
            margin-top: 4px
        }

        button,
        .button {
            display: inline-block;
            background: #1d4ed8;
            color: #fff;
            border: 0;
            border-radius: 6px;
            padding: 8px 14px;
            font: inherit;
            cursor: pointer;
            text-decoration: none
        }

        header button {
            background: transparent;
            border: 1px solid #fff
        }

        .scroll {
            overflow-x: auto;
            background: #fff;
            border-radius: 8px;
            margin-top: 12px;
            box-shadow: 0 1px 3px #0002
        }

        table {
            border-collapse: collapse;
            width: 100%
        }

        td,
        th {
            border-bottom: 1px solid #e3e7ef;
            padding: 10px;
            text-align: left
        }

        th {
            background: #e8edf8
        }

        td form {
            display: inline
        }

        @media(max-width:480px) {

            td,
            th {
                padding: 8px 6px;
                font-size: .85rem
            }
        }

        .error {
            color: #b00020
        }

        .ok {
            color: #0a6b2d
        }
    </style>
</head>

<body>
    <header>
        <strong>CampusMatch</strong>
        <?php if (empty($committee)): ?>
            <?php foreach (['events', 'sports', 'teams', 'matches', 'committees', 'results'] as $link): ?>
                <a href="<?= site_url("admin/$link") ?>"><?= ucfirst($link) ?></a>
            <?php endforeach ?>
            <form method="post" action="<?= site_url('admin/logout') ?>"><?= csrf_field() ?><button>Logout</button></form>
        <?php endif ?>
    </header>