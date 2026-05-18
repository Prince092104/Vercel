<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="/public/style.css" />
    <title>Plant - Phil Plant Encyclopedia</title>
</head>

<body>
    <main class="container">
        <header class="header">
            <a class="back" href="/">← Home</a>
            <h1><?= htmlspecialchars($plant['name'] ?? '') ?></h1>
        </header>

        <?php if (!empty($plant)): ?>
            <section class="card">
                <p class="muted">ID: <?= htmlspecialchars($plant['id'] ?? '') ?></p>
                <h2>Description</h2>
                <p><?= nl2br(htmlspecialchars($plant['description'] ?? '')) ?></p>

                <div class="meta">
                    <div>
                        <h3>Regions</h3>
                        <ul class="list small">
                            <?php foreach (($plant['regions'] ?? []) as $r): ?>
                                <li><?= htmlspecialchars($r) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div>
                        <h3>Provinces</h3>
                        <ul class="list small">
                            <?php foreach (($plant['provinces'] ?? []) as $p): ?>
                                <li><?= htmlspecialchars($p) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div>
                        <h3>Municipalities</h3>
                        <ul class="list small">
                            <?php foreach (($plant['municipalities'] ?? []) as $m): ?>
                                <li><?= htmlspecialchars($m) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </section>
        <?php else: ?>
            <p>Plant not found.</p>
        <?php endif; ?>
    </main>
</body>

</html>