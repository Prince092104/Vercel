<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/public/style.css" />
    <title>Province - Phil Plant Encyclopedia</title>
</head>

<body>
    <main class="container">
        <header class="header">
            <a class="back" href="/">← Home</a>
            <h1><?= htmlspecialchars($province ?? '') ?></h1>
            <p>Select a municipality.</p>
        </header>

        <section>
            <h2>Municipalities</h2>
            <ul class="list">
                <?php foreach (($municipalities ?? []) as $municipality): ?>
                    <?php $url = '/municipality/' . rawurlencode($municipality); ?>
                    <li><a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>"><?= htmlspecialchars($municipality) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <?php if (empty($municipalities ?? [])): ?>
                <p>No municipalities found.</p>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>