<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/public/style.css" />
    <title>Municipality - Phil Plant Encyclopedia</title>
</head>

<body>
    <main class="container">
        <header class="header">
            <a class="back" href="/">← Home</a>
            <h1><?= htmlspecialchars($municipality ?? '') ?></h1>
            <p>Plants found here.</p>
        </header>

        <section>
            <h2>Plants</h2>
            <?php if (!empty($plantsList ?? [])): ?>
                <ul class="list">
                    <?php foreach (($plantsList ?? []) as $plant): ?>
                        <?php $url = '/plant/' . rawurlencode($plant['id'] ?? ''); ?>
                        <li>
                            <a href="<?= htmlspecialchars($url, ENT_QUOTES) ?>">
                                <?= htmlspecialchars($plant['name'] ?? '') ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>No plants found.</p>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>