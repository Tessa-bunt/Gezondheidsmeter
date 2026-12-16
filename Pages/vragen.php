<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('super_admin');
$activePage = 'vragen';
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
                <p class="questions-eyebrow">Vragen &amp; scoremodel</p>
                <h1 id="questions-title">De juiste vraag maakt verschil.</h1>
                <p>Beheer de dagelijkse vragenlijst per thema. Wijzigingen gelden vanaf een volgende publicatie.</p>
            </section>

            <div class="questions-publication">
                <p><strong>Concept v1.1</strong><span aria-hidden="true">·</span><strong>Live v1.0</strong><span aria-hidden="true">·</span><strong>6 thema's / 6 vragen</strong></p>
                <button class="questions-button" type="button">Publiceer nieuwe versie</button>
            </div>

            <section class="questions-table-card" aria-label="Dagelijkse vragen">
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
                        <tbody>
                            <tr>
                                <th scope="row">Werk &amp; studie</th>
                                <td>Hoeveel stress ervaarde je vandaag?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                            <tr>
                                <th scope="row">Sport &amp; beweging</th>
                                <td>Hoeveel minuten bewoog je vandaag?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                            <tr>
                                <th scope="row">Voeding</th>
                                <td>Hoe vaak at je groente of fruit?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                            <tr>
                                <th scope="row">Alcohol</th>
                                <td>Hoeveel glazen alcohol dronk je?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                            <tr>
                                <th scope="row">Roken &amp; drugs</th>
                                <td>Heb je gerookt of drugs gebruikt?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                            <tr>
                                <th scope="row">Slaap</th>
                                <td>Hoeveel uur heb je geslapen?</td>
                                <td>Enkele keuze</td>
                                <td><button class="questions-row-action" type="button">Bewerken</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav class="questions-pagination" aria-label="Paginering">
                    <span>1–4 van 24 vragen</span>
                    <div>
                        <a href="#vorige-pagina" aria-label="Vorige pagina">‹</a>
                        <a class="is-current" href="#pagina-1" aria-current="page">1</a>
                        <a href="#pagina-2">2</a>
                        <a href="#pagina-3">3</a>
                        <span aria-hidden="true">…</span>
                        <a href="#pagina-6">6</a>
                        <a href="#volgende-pagina" aria-label="Volgende pagina">›</a>
                    </div>
                </nav>
            </section>

            <section class="questions-builder" aria-labelledby="questions-builder-title">
                <h2 id="questions-builder-title">Een passend antwoord op elke vraag.</h2>
                <p>Kies per vraag een antwoordtype. Hieronder zie je de instellingen en een voorbeeld voor elk type.</p>

                <fieldset class="questions-editor">
                    <legend class="visually-hidden">Kies een vraagtype en bekijk de instellingen</legend>
                    <input class="questions-type-input visually-hidden" type="radio" name="question-type" id="question-type-yes-no" checked>
                    <input class="questions-type-input visually-hidden" type="radio" name="question-type" id="question-type-single">
                    <input class="questions-type-input visually-hidden" type="radio" name="question-type" id="question-type-multiple">
                    <input class="questions-type-input visually-hidden" type="radio" name="question-type" id="question-type-number">
                    <input class="questions-type-input visually-hidden" type="radio" name="question-type" id="question-type-smiley">

                    <div class="questions-type-tabs" aria-label="Vraagtype">
                        <label for="question-type-yes-no">Ja/Nee</label>
                        <label for="question-type-single">Enkele keuze</label>
                        <label for="question-type-multiple">Meerkeuze</label>
                        <label for="question-type-number">Getal</label>
                        <label for="question-type-smiley">Smileyschaal</label>
                    </div>

                    <div class="questions-setups">
                        <section class="questions-setup questions-setup--yes-no" aria-labelledby="setup-yes-no-title">
                            <h3 id="setup-yes-no-title">Ja/Nee</h3>
                            <p class="questions-instruction">Precies 2 antwoorden · één antwoord kiezen</p>
                            <label class="questions-field-label" for="yes-no-example">Voorbeeldvraag</label>
                            <input class="questions-text-input" id="yes-no-example" type="text" value="Heb je vandaag alcohol gedronken?">
                            <div class="questions-answer-heading"><span>Vaste antwoorden</span></div>
                            <div class="questions-answer-columns"><span>Antwoord</span><span>Punten (0–100)</span></div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Ja antwoord" type="text" value="Ja">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor Ja" type="number" value="0">
                            </div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Nee antwoord" type="text" value="Nee">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor Nee" type="number" value="100">
                            </div>
                            <p class="questions-help">Ja en Nee staan vast. Antwoorden toevoegen of verwijderen is niet mogelijk.</p>
                            <p class="questions-field-label">Voorbeeld voor deelnemer</p>
                            <div class="questions-preview questions-preview--two">
                                <span>Ja</span>
                                <span><b aria-hidden="true">●</b> Nee</span>
                            </div>
                        </section>

                        <section class="questions-setup questions-setup--single" aria-labelledby="setup-single-title">
                            <h3 id="setup-single-title">Enkele keuze</h3>
                            <p class="questions-instruction">Eén antwoord kiezen · minimaal 2 antwoorden</p>
                            <label class="questions-field-label" for="single-example">Voorbeeldvraag</label>
                            <input class="questions-text-input" id="single-example" type="text" value="Hoeveel stress ervaarde je vandaag?">
                            <div class="questions-answer-columns"><span>Antwoord</span><span>Punten (0–100)</span></div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: weinig stress" type="text" value="Weinig stress">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor weinig stress" type="number" value="100">
                            </div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: gemiddelde stress" type="text" value="Gemiddelde stress">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor gemiddelde stress" type="number" value="50">
                            </div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: veel stress" type="text" value="Veel stress">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor veel stress" type="number" value="0">
                            </div>
                            <button class="questions-inline-button" type="button">+ Antwoord toevoegen</button>
                            <p class="questions-help">De deelnemer kiest één antwoord uit de lijst.</p>
                            <p class="questions-field-label">Voorbeeld voor deelnemer</p>
                            <div class="questions-choice-preview">
                                <span>○ Weinig stress</span><span>○ Gemiddelde stress</span><span>○ Veel stress</span>
                            </div>
                        </section>

                        <section class="questions-setup questions-setup--multiple" aria-labelledby="setup-multiple-title">
                            <h3 id="setup-multiple-title">Meerkeuze</h3>
                            <p class="questions-instruction">2–20 antwoorden · meerdere antwoorden kiezen</p>
                            <label class="questions-field-label" for="multiple-example">Voorbeeldvraag</label>
                            <input class="questions-text-input" id="multiple-example" type="text" value="Welke vormen van beweging deed je vandaag?">
                            <div class="questions-answer-columns"><span>Antwoord</span><span>Punten (0–100)</span></div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: wandelen" type="text" value="Wandelen">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor wandelen" type="number" value="30">
                            </div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: fietsen" type="text" value="Fietsen">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor fietsen" type="number" value="40">
                            </div>
                            <div class="questions-answer-row">
                                <input class="questions-text-input" aria-label="Antwoord: sporten" type="text" value="Sporten">
                                <input class="questions-text-input questions-score-input" aria-label="Punten voor sporten" type="number" value="50">
                            </div>
                            <p class="questions-help">3 / 20 antwoorden</p>
                            <button class="questions-inline-button" type="button">+ Antwoord toevoegen</button>
                            <p class="questions-help">Minimaal 2, maximaal 20 antwoorden. Toevoegen stopt bij 20; verwijderen stopt bij 2.</p>
                            <p class="questions-field-label">Voorbeeld voor deelnemer</p>
                            <div class="questions-choice-preview">
                                <span>☑ Wandelen</span><span>☑ Fietsen</span><span>□ Sporten</span>
                            </div>
                        </section>

                        <section class="questions-setup questions-setup--number" aria-labelledby="setup-number-title">
                            <h3 id="setup-number-title">Getal</h3>
                            <p class="questions-instruction">Getalswaarde met grenzen, eenheid en puntenbereiken</p>
                            <label class="questions-field-label" for="number-example">Voorbeeldvraag</label>
                            <input class="questions-text-input" id="number-example" type="text" value="Hoeveel minuten bewoog je vandaag?">
                            <div class="questions-number-fields">
                                <label>Ondergrens<input class="questions-text-input" type="number" value="0"></label>
                                <label>Bovengrens<input class="questions-text-input" type="number" value="180"></label>
                                <label>Eenheid<input class="questions-text-input" type="text" value="minuten"></label>
                            </div>
                            <p class="questions-field-label">Bereiken met punten</p>
                            <p class="questions-help">Van en tot zijn inclusief. Bereiken sluiten op elkaar aan, zonder overlap of gaten.</p>
                            <div class="questions-range-heading"><span>Van</span><span>Tot en met</span><span>Punten</span></div>
                            <div class="questions-range-row"><input class="questions-text-input" aria-label="Bereik vanaf" type="number" value="0"><input class="questions-text-input" aria-label="Bereik tot" type="number" value="14"><input class="questions-text-input" aria-label="Punten voor bereik" type="number" value="20"></div>
                            <div class="questions-range-row"><input class="questions-text-input" aria-label="Bereik vanaf" type="number" value="15"><input class="questions-text-input" aria-label="Bereik tot" type="number" value="30"><input class="questions-text-input" aria-label="Punten voor bereik" type="number" value="60"></div>
                            <div class="questions-range-row"><input class="questions-text-input" aria-label="Bereik vanaf" type="number" value="31"><input class="questions-text-input" aria-label="Bereik tot" type="number" value="180"><input class="questions-text-input" aria-label="Punten voor bereik" type="number" value="100"></div>
                            <button class="questions-inline-button" type="button">+ Bereik toevoegen</button>
                            <p class="questions-field-label">Voorbeeld voor deelnemer</p>
                            <input class="questions-text-input" aria-label="Voorbeeld invoer getal" type="text" value="45 minuten">
                        </section>

                        <section class="questions-setup questions-setup--smiley" aria-labelledby="setup-smiley-title">
                            <h3 id="setup-smiley-title">Smileyschaal</h3>
                            <p class="questions-instruction">Geen extra instellingen</p>
                            <label class="questions-field-label" for="smiley-example">Voorbeeldvraag</label>
                            <input class="questions-text-input" id="smiley-example" type="text" value="Hoe voel je je vandaag?">
                            <p class="questions-help">Dit antwoordtype is direct klaar voor gebruik. Er zijn geen extra velden om in te stellen.</p>
                            <p class="questions-field-label">Voorbeeld voor deelnemer</p>
                            <div class="questions-smiley-preview" aria-label="Voorbeeld smileyschaal">
                                <span>😞</span><span>🙁</span><span>😐</span><span class="is-selected">🙂</span><span>😄</span>
                            </div>
                            <div class="questions-smiley-labels"><span>Niet goed</span><span>Heel goed</span></div>
                        </section>
                    </div>
                </fieldset>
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

            <footer class="questions-page__footer">
                <p>Wijzigingen worden bewaard in de conceptversie.</p>
                <button class="questions-button" type="button">+ Nieuwe vraag aanmaken</button>
            </footer>
        </main>
    </div>
</body>
</html>
