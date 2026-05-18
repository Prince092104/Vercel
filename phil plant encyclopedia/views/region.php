<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/public/style.css" />
    <title>Region - Phil Plant Encyclopedia</title>
</head>

<body>
    <main class="container">
        <header class="header">
            <a class="back" href="/">← Home</a>
            <h1><?= htmlspecialchars($region ?? '') ?></h1>
            <p>Select a province.</p>
        </header>

        <section>
            <h2>Provinces</h2>
            <ul class="list">
                <?php foreach (($provinces ?? []) as $province): ?>
                    <?php $url = '/province/' . rawurlencode($province); ?>
                    <li><a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>"><?= htmlspecialchars($province) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <?php if (empty($provinces ?? [])): ?>
                <p>No provinces found.</p>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>