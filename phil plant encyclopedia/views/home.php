<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/public/style.css" />
    <title>Phil Plant Encyclopedia</title>
</head>

<body>
    <main class="container">
        <header class="header">
            <h1>Phil Plant Encyclopedia</h1>
            <p>Select a region to begin.</p>
        </header>

        <section>
            <h2>Regions</h2>
            <ul class="list">
                <?php foreach (($regions ?? []) as $region): ?>
                    <?php $url = '/region/' . rawurlencode($region); ?>
                    <li><a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>"><?= htmlspecialchars($region) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>
</body>

</html>