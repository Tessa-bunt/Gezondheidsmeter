<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('super_admin');
$activePage = 'artikelen';
$articles = [
    ['title' => 'Klein beginnen met stoppen.', 'theme' => 'Roken & drugs', 'status' => 'Gepubliceerd', 'updated' => '14 dec', 'image' => 'forest'],
    ['title' => 'Rust in je avond, energie in je dag', 'theme' => 'Slaap', 'status' => 'Gepubliceerd', 'updated' => '12 dec', 'image' => 'evening'],
    ['title' => 'Gezond eten hoeft niet ingewikkeld', 'theme' => 'Voeding', 'status' => 'Gepubliceerd', 'updated' => '11 dec', 'image' => 'food'],
    ['title' => 'Een pauze voor een helderder hoofd', 'theme' => 'Werk & studie', 'status' => 'Gepubliceerd', 'updated' => '10 dec', 'image' => 'work'],
    ['title' => 'Bewegen op jouw manier', 'theme' => 'Sport & beweging', 'status' => 'Gepubliceerd', 'updated' => '9 dec', 'image' => 'movement'],
    ['title' => 'Bewust kiezen bij een borrel', 'theme' => 'Alcohol', 'status' => 'Concept', 'updated' => '8 dec', 'image' => 'social'],
];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikelen beheren</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="super-admin-layout articles-layout">
        <?php require __DIR__ . '/Components/superAdminSidebar.php'; ?>

        <main class="super-admin-content articles-page">
            <header class="articles-page__header">
                <div class="articles-page__breadcrumb" aria-label="Breadcrumb">
                    <span>Platformbeheer</span>
                    <span aria-hidden="true">/</span>
                    <span>Artikelen</span>
                </div>
                <p><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Super admin</p>
            </header>

            <section class="articles-intro" aria-labelledby="articles-title">
                <h1 id="articles-title">Goede tips beginnen hier.</h1>
                <p>Schrijf, orden en publiceer artikelen voor de gebruikers van de gezondheidsmeter.</p>
            </section>

            <section class="articles-stats" aria-label="Artikelstatistieken">
                <article class="articles-stat">
                    <p>Alle artikelen</p>
                    <strong>6</strong>
                </article>
                <article class="articles-stat">
                    <p>Gepubliceerd</p>
                    <strong>5</strong>
                </article>
                <article class="articles-stat">
                    <p>Concept</p>
                    <strong>1</strong>
                </article>
            </section>

            <div class="articles-toolbar" role="search">
                <label class="articles-search">
                    <span class="visually-hidden">Zoek artikelen</span>
                    <input type="search" placeholder="Zoek artikel..." aria-label="Zoek artikel" data-article-search>
                </label>
                <label class="articles-filter">
                    <span class="visually-hidden">Filter op thema</span>
                    <select aria-label="Filter op thema" data-article-theme>
                        <option>Alle thema's</option>
                        <option>Roken &amp; drugs</option>
                        <option>Slaap</option>
                        <option>Voeding</option>
                        <option>Werk &amp; studie</option>
                        <option>Sport &amp; beweging</option>
                        <option>Alcohol</option>
                    </select>
                </label>
                <label class="articles-filter">
                    <span class="visually-hidden">Filter op status</span>
                    <select aria-label="Filter op status" data-article-status>
                        <option>Alle statussen</option>
                        <option>Gepubliceerd</option>
                        <option>Concept</option>
                    </select>
                </label>
                <a class="articles-button" href="artikel-bewerken.php?nieuw=1">+ Nieuw artikel</a>
            </div>

            <section class="articles-table-card" aria-label="Artikelen">
                <div class="articles-table-scroll">
                    <table class="articles-table">
                        <thead>
                            <tr>
                                <th scope="col">Preview</th>
                                <th scope="col">Titel</th>
                                <th scope="col">Thema</th>
                                <th scope="col">Status</th>
                                <th scope="col">Bijgewerkt</th>
                                <th scope="col">Actie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $index => $article): ?>
                                <tr data-article-row data-theme="<?= htmlspecialchars($article['theme'], ENT_QUOTES, 'UTF-8') ?>" data-status="<?= htmlspecialchars($article['status'], ENT_QUOTES, 'UTF-8') ?>">
                                    <td>
                                        <span class="articles-thumbnail articles-thumbnail--<?= htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8') ?>" role="img" aria-label="Afbeelding bij <?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>"></span>
                                    </td>
                                    <th scope="row"><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></th>
                                    <td><?= htmlspecialchars($article['theme'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($article['status'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($article['updated'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><a href="artikel-bewerken.php?id=<?= $index + 1 ?>">Bewerken</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="articles-count" data-article-count>6 artikelen · Toon 10 per pagina</p>
            </section>

            <aside class="articles-tip">
                <h2>Een tip is geen medisch advies.</h2>
                <p>Controleer inhoud, leesbaarheid en bronvermelding voordat je publiceert. Concepten zijn niet zichtbaar voor gebruikers. Gearchiveerde artikelen verdwijnen uit het aanbod.</p>
            </aside>
        </main>
    </div>
    <script src="../js/superadmin-pages.js" defer></script>
</body>
</html>
