<?php
require_once __DIR__ . '/pageAccess.php';
requirePageRole('team_admin');
?>
<aside class="team-admin-sidebar" aria-label="Team admin navigatie">
    <div class="team-admin-sidebar__brand">
        <h1>Vitaal</h1>
        <p>GEZOND MET AANDACHT</p>
    </div>

    <p class="team-admin-sidebar__role">Team admin</p>

    <nav aria-label="Hoofdnavigatie">
        <ul class="team-admin-sidebar__links">
            <li>
                <a href="overzicht.php"<?= isset($activePage) && $activePage === 'overzicht' ? ' class="is-active" aria-current="page"' : '' ?>>overzicht</a>
            </li>
            <li>
                <a href="leden.php"<?= isset($activePage) && $activePage === 'leden' ? ' class="is-active" aria-current="page"' : '' ?>>leden</a>
            </li>
            <li>
                <a href="TeamInstellingen.php"<?= isset($activePage) && $activePage === 'TeamInstellingen' ? ' class="is-active" aria-current="page"' : '' ?>>teaminstellingen</a>
            </li>
        </ul>
    </nav>

    <section class="team-admin-sidebar__privacy">
        <h2 id="team-admin-privacy-title">Privacy voorop.</h2>
        <p>Geen toegang tot individuele antwoorden of scores.</p>
    </section>

    <form method="post" action="../logout">
        <?php
        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
        ?>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <button class="team-admin-sidebar__logout" type="submit">Uitloggen</button>
    </form>
</aside>
