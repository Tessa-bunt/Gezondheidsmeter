<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('team_admin');
$activePage = 'leden';
require __DIR__ . '/Placeholders/placeholderLeden.php';
$searchTerm = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$members = $TestArrayUsers;

if ($searchTerm !== '') {
    $members = array_values(array_filter(
        $members,
        static fn (array $member): bool => stripos(implode(' ', $member), $searchTerm) !== false
    ));
}

$membersPerPage = 5;
$totalMembers = count($members);
$totalPages = max(1, (int) ceil($totalMembers / $membersPerPage));
$requestedPage = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT);
$currentPage = is_int($requestedPage) ? min(max(1, $requestedPage), $totalPages) : 1;
$pageMembers = array_slice($members, ($currentPage - 1) * $membersPerPage, $membersPerPage);
$paginationQuery = $_GET;
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leden beheren</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="team-admin-layout team-admin-members-layout">
        <?php require __DIR__ . '/Components/TeamAdminSidebar.php'; ?>

        <main class="team-admin-content team-admin-members">
            <header class="teams-page__header">
                <div class="teams-page__breadcrumb" aria-label="Breadcrumb">
                    <span>Teambeheer</span>
                    <span aria-hidden="true">/</span>
                    <span>Hogeschool Utrecht</span>
                </div>
                <p class="teams-page__account"><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Team admin</p>
            </header>

            <section class="teams-page__intro" aria-labelledby="team-members-title">
                <h1 id="team-members-title">Een team begint bij mensen.</h1>
                <p>Beheer lidmaatschappen en uitnodigingen, niet de gezondheid van individuele leden.</p>
            </section>

            <form class="team-members-toolbar" role="search" action="" method="get">
                <label class="visually-hidden" for="member-search">Zoek op naam of e-mailadres</label>
                <input id="member-search" name="q" type="search" value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>" placeholder="Zoek op naam of e-mailadres...">
                <button class="team-members-invite-button" type="button">+ Lid uitnodigen</button>
            </form>

            <section class="team-members-card" aria-labelledby="team-members-list-title">
                <h2 id="team-members-list-title">Leden · <?= number_format($totalMembers, 0, ',', '.') ?></h2>
                <div class="team-members-table-scroll">
                    <table class="team-members-table">
                        <thead>
                            <tr>
                                <th scope="col">Naam</th>
                                <th scope="col">E-mailadres</th>
                                <th scope="col">Rol</th>
                                <th scope="col">Lidmaatschap</th>
                                <th scope="col">Actie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pageMembers as $member): ?>
                                <tr>
                                    <th scope="row"><?= htmlspecialchars($member[0], ENT_QUOTES, 'UTF-8') ?></th>
                                    <td><?= htmlspecialchars($member[1], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($member[2], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($member[3], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <button type="button" class="team-members-row-action">
                                            <?= htmlspecialchars($member[4], ENT_QUOTES, 'UTF-8') ?>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($pageMembers === []): ?>
                                <tr>
                                    <td colspan="5">Geen leden gevonden.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="team-members-pagination">
                    <p>
                        <?php if ($totalMembers > 0): ?>
                            <?= ($currentPage - 1) * $membersPerPage + 1 ?>–<?= min($currentPage * $membersPerPage, $totalMembers) ?>
                        <?php else: ?>
                            0
                        <?php endif; ?>
                        van <?= number_format($totalMembers, 0, ',', '.') ?> leden
                    </p>
                    <nav aria-label="Paginering leden">
                        <?php if ($currentPage > 1): ?>
                            <?php $paginationQuery['page'] = $currentPage - 1; ?>
                            <a href="?<?= htmlspecialchars(http_build_query($paginationQuery), ENT_QUOTES, 'UTF-8') ?>" aria-label="Vorige pagina">‹</a>
                        <?php endif; ?>
                        <?php
                            $firstVisiblePage = max(1, min($currentPage - 1, $totalPages - 2));
                            $lastVisiblePage = min($totalPages, $firstVisiblePage + 2);

                            if ($firstVisiblePage > 1) {
                                $paginationQuery['page'] = 1;
                                echo '<a href="?' . htmlspecialchars(http_build_query($paginationQuery), ENT_QUOTES, 'UTF-8') . '">1</a>';
                                if ($firstVisiblePage > 2) {
                                    echo '<span aria-hidden="true">…</span>';
                                }
                            }

                            for ($page = $firstVisiblePage; $page <= $lastVisiblePage; $page++) {
                                $paginationQuery['page'] = $page;
                                $pageUrl = '?' . htmlspecialchars(http_build_query($paginationQuery), ENT_QUOTES, 'UTF-8');
                                if ($page === $currentPage) {
                                    echo '<a href="' . $pageUrl . '" aria-current="page">' . $page . '</a>';
                                } else {
                                    echo '<a href="' . $pageUrl . '">' . $page . '</a>';
                                }
                            }

                            if ($lastVisiblePage < $totalPages) {
                                if ($lastVisiblePage < $totalPages - 1) {
                                    echo '<span aria-hidden="true">…</span>';
                                }
                                $paginationQuery['page'] = $totalPages;
                                echo '<a href="?' . htmlspecialchars(http_build_query($paginationQuery), ENT_QUOTES, 'UTF-8') . '">' . $totalPages . '</a>';
                            }
                        ?>
                        <?php if ($currentPage < $totalPages): ?>
                            <?php $paginationQuery['page'] = $currentPage + 1; ?>
                            <a href="?<?= htmlspecialchars(http_build_query($paginationQuery), ENT_QUOTES, 'UTF-8') ?>" aria-label="Volgende pagina">›</a>
                        <?php endif; ?>
                    </nav>
                </div>
            </section>

            <aside class="team-members-invite-card" aria-labelledby="team-invite-title">
                <h2 id="team-invite-title">Samen deelnemen</h2>
                <button type="button">Genereer link</button>
                <p>Een lid verwijderen trekt alleen teamtoegang in. Persoonlijke gezondheidsgegevens blijven privé.</p>
                <strong>Geen persoonlijke gezondheidsgegevens in deze lijst.</strong>
            </aside>
        </main>
    </div>
</body>
</html>
