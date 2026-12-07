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

    <section class="team-admin-sidebar__privacy" aria-labelledby="team-admin-privacy-title">
        <h2 id="team-admin-privacy-title">Privacy voorop.</h2>
        <p>Geen toegang tot individuele antwoorden of scores.</p>
    </section>

    <a class="team-admin-sidebar__logout" href="../logout.php">Uitloggen</a>
</aside>
