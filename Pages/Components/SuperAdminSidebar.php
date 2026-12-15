<?php
require_once __DIR__ . '/pageAccess.php';
requirePageRole('super_admin');
?>
<aside class="super-admin-sidebar" aria-label="Super admin navigatie">
    <div class="super-admin-sidebar__brand">
        <h1>Vitaal</h1>
        <p>GEZOND MET AANDACHT</p>
    </div>

    <p class="super-admin-sidebar__role">Super admin</p>

    <nav aria-label="Hoofdnavigatie">
        <ul class="super-admin-sidebar__links">
            <li>
                <a href="teams.php"<?= isset($activePage) && $activePage === 'teams' ? ' class="is-active" aria-current="page"' : '' ?>>Teams</a>
            </li>
            <li>
                <a href="vragen.php"<?= isset($activePage) && $activePage === 'vragen' ? ' class="is-active" aria-current="page"' : '' ?>>Vragen</a>
            </li>
            <li>
                <a href="artikelen.php"<?= isset($activePage) && $activePage === 'artikelen' ? ' class="is-active" aria-current="page"' : '' ?>>Artikelen</a>
            </li>
        </ul>
    </nav>

    <section class="super-admin-sidebar__privacy" aria-labelledby="super-admin-privacy-title">
        <h2 id="super-admin-privacy-title">Privacy voorop.</h2>
        <p>Geen toegang tot individuele antwoorden of scores.</p>
    </section>

    <form method="post" action="../logout">
        <?php
        $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
        ?>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <button class="super-admin-sidebar__logout" type="submit">Uitloggen</button>
    </form>
</aside>
