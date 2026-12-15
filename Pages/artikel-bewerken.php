<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('super_admin');
$activePage = 'artikelen';
$isNewArticle = isset($_GET['nieuw']) && $_GET['nieuw'] === '1';
$articleTitle = $isNewArticle ? 'Nieuw artikel' : 'Klein beginnen met stoppen.';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isNewArticle ? 'Nieuw artikel' : 'Artikel bewerken' ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="super-admin-layout articles-layout">
        <?php require __DIR__ . '/Components/superAdminSidebar.php'; ?>

        <main class="super-admin-content articles-page articles-editor-page">
            <header class="articles-page__header">
                <div class="articles-page__breadcrumb" aria-label="Breadcrumb">
                    <span>Platformbeheer</span>
                    <span aria-hidden="true">/</span>
                    <a href="artikelen.php">Artikelen</a>
                </div>
                <p><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Super admin</p>
            </header>

            <a class="articles-back-link" href="artikelen.php">‹ Terug naar artikelen</a>

            <section class="articles-editor-intro" aria-labelledby="article-title">
                <h1 id="article-title"><?= htmlspecialchars($articleTitle, ENT_QUOTES, 'UTF-8') ?></h1>
                <?php if (!$isNewArticle): ?>
                    <p>Gepubliceerd · Roken &amp; drugs · Redactie Vitaal</p>
                <?php endif; ?>
            </section>

            <div class="articles-editor-actions">
                <button class="articles-button articles-button--soft" type="button" data-save-article>Wijzigingen opslaan</button>
                <button class="articles-button" type="button" data-publish-article>Publiceer wijzigingen</button>
            </div>
            <p class="sa-editor-status" role="status" data-article-status-message></p>

            <div class="articles-editor-grid">
                <section class="articles-form-card" aria-label="Artikelinhoud">
                    <label class="articles-field" for="article-name">
                        <span>Titel</span>
                        <input id="article-name" data-article-title type="text" value="<?= $isNewArticle ? '' : 'Klein beginnen met stoppen.' ?>" placeholder="Geef je artikel een titel" required>
                    </label>

                    <label class="articles-field" for="article-intro">
                        <span>Introductie</span>
                        <textarea id="article-intro" data-article-intro rows="2" placeholder="Korte introductie voor je artikel"><?= $isNewArticle ? '' : 'Een rookvrij leven begint niet met perfect zijn, maar met één haalbare stap.' ?></textarea>
                    </label>

                    <div class="articles-field">
                        <span>Banner / previewafbeelding *</span>
                        <div class="articles-banner articles-banner--forest" data-article-banner role="img" aria-label="Voorbeeldafbeelding van twee mensen die wandelen in het bos"></div>
                        <div class="articles-image-controls">
                            <button class="articles-button articles-button--soft" type="button" data-choose-article-image>Afbeelding vervangen</button>
                            <input class="visually-hidden" type="file" accept="image/png,image/jpeg,image/webp" data-article-image-input>
                            <p>JPG, PNG of WebP · bij voorkeur 1600 × 900 px (16:9)</p>
                        </div>
                        <p class="articles-help">Verplicht bij publicatie. Dezelfde afbeelding verschijnt als banner en als preview in het artikeloverzicht.</p>
                    </div>

                    <label class="articles-field" for="article-alt">
                        <span>Alt-tekst</span>
                        <input id="article-alt" data-article-alt type="text" value="<?= $isNewArticle ? '' : 'Twee mensen wandelen samen over een groen bospad.' ?>" placeholder="Beschrijf de afbeelding">
                    </label>

                    <div class="articles-field">
                        <span>Artikeltekst</span>
                        <div class="articles-rich-editor">
                            <div class="articles-rich-toolbar" aria-label="Tekstopmaak">
                                <button type="button" aria-label="Vet" data-rich-command="bold"><strong>B</strong></button>
                                <button type="button" aria-label="Cursief" data-rich-command="italic"><em>I</em></button>
                                <button type="button" aria-label="Kop 2" data-rich-command="formatBlock" data-rich-value="h2">H2</button>
                                <button type="button" aria-label="Lijst" data-rich-command="insertUnorderedList">Lijst</button>
                                <button type="button" aria-label="Link" data-rich-command="createLink">Link</button>
                            </div>
                            <div class="articles-rich-content" contenteditable="true" role="textbox" aria-label="Artikeltekst" aria-multiline="true" data-article-content>
                                <?php if (!$isNewArticle): ?>
                                    <h2>Je hoeft het niet alleen te doen.</h2>
                                    <p>Vraag iemand die je vertrouwt om je te steunen bij je eerste rookvrije moment.</p>
                                    <h3>01&nbsp; Herken je vaste moment</h3>
                                    <p>Rook je vaak na de lunch of tijdens een pauze? Kies één van die momenten. Bedenk vooraf wat je dan anders kunt doen: een korte wandeling, thee zetten of iemand bellen.</p>
                                    <h3>02&nbsp; Maak je stap klein</h3>
                                    <p>Spreek met jezelf af dat je vandaag dat ene moment overslaat. Noteer daarna hoe dat voelde. Gaat het anders dan gepland? Morgen kun je opnieuw beginnen.</p>
                                    <h3>03&nbsp; Zoek passende hulp</h3>
                                    <p>Wil je stoppen met roken of drugs gebruiken en vind je dat lastig? Bespreek het met je huisarts. Samen kun je kijken welke ondersteuning bij jou past.</p>
                                    <p>Probeer het vandaag: wandel vijf minuten na de lunch. Een kleine verandering in je routine kan helpen bij een nieuw begin.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </section>

                <aside class="articles-editor-sidebar">
                    <section class="articles-publication-card" aria-labelledby="publication-title">
                        <h2 id="publication-title">Publicatie</h2>
                        <label class="articles-field" for="article-theme">
                            <span>Thema</span>
                            <select id="article-theme">
                                <option>Roken &amp; drugs</option>
                                <option>Slaap</option>
                                <option>Voeding</option>
                                <option>Werk &amp; studie</option>
                                <option>Sport &amp; beweging</option>
                                <option>Alcohol</option>
                            </select>
                        </label>
                        <label class="articles-field" for="article-author">
                            <span>Auteur</span>
                            <input id="article-author" data-article-author type="text" value="Redactie Vitaal">
                        </label>
                        <label class="articles-field" for="article-duration">
                            <span>Leestijd</span>
                            <input id="article-duration" data-article-duration type="text" value="4 minuten">
                        </label>
                        <label class="articles-field" for="article-status">
                            <span>Status</span>
                            <select id="article-status" data-article-status-select>
                                <option<?= $isNewArticle ? '' : ' selected' ?>>Gepubliceerd</option>
                                <option<?= $isNewArticle ? ' selected' : '' ?>>Concept</option>
                            </select>
                        </label>
                        <p class="articles-updated">Laatst bijgewerkt · 14 december</p>
                    </section>

                    <section class="articles-preview-card" id="article-preview" aria-label="Voorbeeld voor gebruikers">
                        <div class="articles-preview-image articles-banner--forest" data-article-preview-image role="img" aria-label="Mensen wandelen in een bos"></div>
                        <p class="articles-preview-meta" data-sidebar-article-meta>Roken &amp; drugs · 4 min</p>
                        <h2 data-article-preview-title><?= $isNewArticle ? 'Nieuw artikel' : 'Klein beginnen<br>met stoppen.' ?></h2>
                        <p>Zo verzacht je artikel in de app.</p>
                    </section>

                    <section class="articles-publish-tip">
                        <h2>Voor je publiceert</h2>
                        <p>Controleer de inhoud en eventuele bronnen. Voeg geen persoonlijke gezondheidsgegevens toe. Een banner / previewafbeelding is verplicht.</p>
                    </section>

                    <button class="articles-button articles-button--soft articles-archive-button" type="button" data-archive-article>Artikel archiveren</button>
                    <button class="articles-button articles-button--soft articles-sidebar-action" type="button" data-open-dialog="article-preview-dialog">Voorbeeld bekijken</button>
                </aside>
            </div>
        </main>
    </div>

    <dialog class="sa-dialog sa-dialog--article" id="article-preview-dialog" aria-labelledby="article-preview-title">
        <section class="sa-article-preview">
            <header>
                <h2 id="article-preview-title">Voorbeeld in de app</h2>
                <button class="sa-dialog__cancel" type="button" data-close-dialog>Sluiten</button>
            </header>
            <div class="sa-article-preview__scroll">
                <div class="sa-article-preview__image articles-banner--forest" data-modal-article-image role="img" aria-label="Artikelafbeelding"></div>
                <p class="articles-preview-meta" data-modal-article-meta>ROKEN &amp; DRUGS · 4 MIN LEZEN</p>
                <h1 data-modal-article-title>Klein beginnen met stoppen.</h1>
                <p data-modal-article-intro>Een rookvrij leven begint niet met perfect zijn, maar met één haalbare stap.</p>
                <div class="sa-article-preview__callout">
                    <h2>Je hoeft het niet alleen te doen.</h2>
                    <p>Vraag iemand die je vertrouwt om je te steunen bij je eerste rookvrije moment.</p>
                </div>
                <div data-modal-article-content></div>
            </div>
        </section>
    </dialog>

    <script src="../js/superadmin-pages.js" defer></script>
</body>
</html>
