<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('super_admin');
$activePage = 'vragen';
$themes = ['Werk & studie', 'Sport & beweging', 'Voeding', 'Alcohol', 'Roken & drugs', 'Slaap'];
$questions = [
    ['theme' => 'Werk & studie', 'question' => 'Hoeveel stress ervaarde je vandaag?', 'type' => 'Enkele keuze'],
    ['theme' => 'Sport & beweging', 'question' => 'Hoeveel minuten bewoog je vandaag?', 'type' => 'Enkele keuze'],
    ['theme' => 'Voeding', 'question' => 'Hoe vaak at je groente of fruit?', 'type' => 'Enkele keuze'],
    ['theme' => 'Alcohol', 'question' => 'Hoeveel glazen alcohol dronk je?', 'type' => 'Enkele keuze'],
    ['theme' => 'Roken & drugs', 'question' => 'Heb je gerookt of drugs gebruikt?', 'type' => 'Enkele keuze'],
    ['theme' => 'Slaap', 'question' => 'Hoeveel uur heb je geslapen?', 'type' => 'Enkele keuze'],
];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vragen beheren</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="super-admin-layout questions-layout">
        <?php require __DIR__ . '/Components/superAdminSidebar.php'; ?>

        <main class="super-admin-content questions-page">
            <header class="questions-page__header">
                <div class="questions-page__breadcrumb" aria-label="Breadcrumb">
                    <span>Platformbeheer</span>
                    <span aria-hidden="true">/</span>
                    <span>Vitaal</span>
                </div>
                <p><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Super admin</p>
            </header>

            <section class="questions-intro" aria-labelledby="questions-title">
                <h1 id="questions-title">De juiste vraag maakt verschil.</h1>
                <p>Beheer de dagelijkse vragenlijst per thema. Wijzigingen gelden vanaf een volgende publicatie.</p>
            </section>

            <div class="questions-publication">
                <p><strong>Concept v1.1</strong><span aria-hidden="true">·</span><strong data-live-version>Live v1.0</strong><span aria-hidden="true">·</span><strong>6 thema's / <span data-question-total>6</span> vragen</strong></p>
                <button class="questions-button" type="button" data-publish-questions>Publiceer nieuwe versie</button>
                <button class="questions-button" type="button" data-open-dialog="question-dialog">+ Vraag toevoegen</button>
            </div>

            <section class="questions-table-card" aria-label="Dagelijkse vragen">
                <div class="questions-table-heading">
                    <h2>Filter op thema</h2>
                    <p data-question-count>6 vragen · alle thema's</p>
                </div>
                <div class="questions-theme-filters" role="group" aria-label="Filter vragen op thema">
                    <button class="is-active" type="button" data-theme-filter="all" aria-pressed="true">Alle thema's</button>
                    <?php foreach ($themes as $theme): ?>
                        <button type="button" data-theme-filter="<?= htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') ?>" aria-pressed="false"><?= htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') ?></button>
                    <?php endforeach; ?>
                </div>
                <div class="questions-table-scroll">
                    <table class="questions-table">
                        <thead>
                            <tr>
                                <th scope="col">Thema</th>
                                <th scope="col">Dagelijkse vraag</th>
                                <th scope="col">Type</th>
                                <th scope="col">Actie</th>
                            </tr>
                        </thead>
                        <tbody data-question-rows>
                            <?php foreach ($questions as $question): ?>
                                <tr data-question-row data-theme="<?= htmlspecialchars($question['theme'], ENT_QUOTES, 'UTF-8') ?>">
                                    <th scope="row"><?= htmlspecialchars($question['theme'], ENT_QUOTES, 'UTF-8') ?></th>
                                    <td data-question-text><?= htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td data-question-type><?= htmlspecialchars($question['type'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><button class="questions-row-action" type="button" data-edit-question>Bewerken</button></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="sa-editor-status" role="status" data-question-feedback hidden></p>
            </section>

            <aside class="questions-score-card" aria-labelledby="score-model-title">
                <h2 id="score-model-title">Voorstel scoremodel</h2>
                <p class="questions-score-note">Te valideren aan het Programma van Eisen.</p>
                <ul>
                    <li><span>0–49</span><strong>Onvoldoende</strong></li>
                    <li><span>50–74</span><strong>Voldoende</strong></li>
                    <li><span>75–100</span><strong>Goed</strong></li>
                </ul>
                <p>Dagscore: gemiddelde van de 6 themascores, afgerond op een heel getal. Geen check-in is geen score nul.</p>
                <p>Bewaar de gebruikte vragen- en scoreversie bij elke check-in, zodat historie niet stilzwijgend verandert.</p>
            </aside>
        </main>
    </div>

    <dialog class="sa-dialog sa-dialog--question" id="question-dialog" aria-labelledby="question-dialog-title">
        <form class="sa-dialog__form" data-question-form>
            <header class="sa-dialog__header">
                <div>
                    <h2 id="question-dialog-title">Vraag toevoegen</h2>
                    <p>Voeg een vraag toe aan de conceptversie.</p>
                </div>
                <button class="sa-dialog__close" type="button" aria-label="Sluiten" data-close-dialog>×</button>
            </header>
            <label for="question-theme">Thema</label>
            <select id="question-theme" name="theme" required>
                <option value="">Kies een thema</option>
                <?php foreach ($themes as $theme): ?>
                    <option value="<?= htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($theme, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
            <label for="question-text">Vraag</label>
            <input id="question-text" name="question" type="text" placeholder="Schrijf hier je vraag..." required>
            <fieldset class="question-type-picker">
                <legend>Antwoordtype</legend>
                <div class="question-type-options">
                    <button class="is-selected" type="button" data-answer-type="Ja/Nee" aria-pressed="true">Ja/Nee</button>
                    <button type="button" data-answer-type="Enkele keuze" aria-pressed="false">Enkele keuze</button>
                    <button type="button" data-answer-type="Meerkeuze" aria-pressed="false">Meerkeuze</button>
                    <button type="button" data-answer-type="Getal" aria-pressed="false">Getal</button>
                    <button type="button" data-answer-type="Smileyschaal" aria-pressed="false">Smileyschaal</button>
                    <button type="button" data-answer-type="0–10" aria-pressed="false">0–10</button>
                    <button type="button" data-answer-type="Open vraag" aria-pressed="false">Open vraag</button>
                </div>
            </fieldset>
            <section class="question-answer-settings" aria-live="polite">
                <h3 data-answer-heading>Vaste antwoorden</h3>
                <p data-answer-description>Ja en Nee staan vast. Stel per antwoord de punten in.</p>
                <div class="question-answer-line" data-fixed-answer><strong>Ja</strong><label>Punten (0–100)<input type="number" value="0" min="0" max="100"></label></div>
                <div class="question-answer-line" data-fixed-answer><strong>Nee</strong><label>Punten (0–100)<input type="number" value="100" min="0" max="100"></label></div>
            </section>
            <footer class="sa-dialog__actions">
                <button class="sa-dialog__cancel" type="button" data-close-dialog>Annuleren</button>
                <button class="questions-button" type="submit">Opslaan als concept</button>
            </footer>
        </form>
    </dialog>

    <script src="../js/superadmin-pages.js" defer></script>
</body>
</html>
