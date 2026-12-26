<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Médiathèque</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            margin: 0;
            color: #1d2433;
            background: #f6f8fb;
        }

        header {
            background: #0d1b3e;
            padding: .8rem 1.5rem;
        }

        header a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            margin-right: 1.2rem;
        }

        main {
            max-width: 56rem;
            margin: 1.5rem auto;
            padding: 0 1rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th,
        td {
            text-align: left;
            padding: .5rem .7rem;
            border-bottom: 1px solid #dde3ee;
        }

        th {
            background: #eaf0f9;
        }

        .pastille {
            display: inline-block;
            padding: .1rem .6rem;
            border-radius: 1rem;
            font-size: .85rem;
            color: #fff;
        }

        .dispo {
            background: #2a8b57;
        }
         
        .sorti {
            background: #7f8faa;
        }

        .pagination {
            margin-top: 1rem;
        }

        .pagination a,
        .pagination span {
            display: inline-block;
            padding: .2rem .6rem;
            margin-right: .2rem;
        }

        .pagination .courante {
            font-weight: 700;
            background: #0f6cbd;
            color: #fff;
            border-radius: .3rem;
        }

        .dl {
            display: grid;
            grid-template-columns: 12rem 1fr;
            gap: .4rem 1rem;
            background: #fff;
            padding: 1rem;
        }

        dt {
            font-weight: 600;
            color: #51607a;
        }

        dd {
            margin: 0;
        }

        footer {
            text-align: center;
            color: #7a869d;
            font-size: .85rem;
            padding: 2rem 0;
        }
    </style>
</head>

<body>
    <header>
        <a href="/catalogue">Médiathèque</a>
        <a href="/catalogue">Catalogue</a>
    </header>

    <main>
        <?= $contenu ?>
    </main>

    <footer>Projet fil rouge – PHP orienté objet</footer>
</body>

</html>