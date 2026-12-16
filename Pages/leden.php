<?php
require_once __DIR__ . '/Components/pageAccess.php';
requirePageRole('team_admin');
$activePage = 'leden';


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="team-admin-layout">
        <?php require __DIR__ . '/Components/TeamAdminSidebar.php'; ?>
        <?php require __DIR__ . '/Placeholders/placeholderLeden.php';?>

        <main class="team-admin-content">
            <header class="teams-page__header">
                <div class="teams-page__breadcrumb" aria-label="Breadcrumb">
                    <span>TEAMBEHEER</span>
                    <span aria-hidden="true">/</span>
                    <span>Vitaal</span>
                </div>
                <p class="teams-page__account"><?= htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> · Team admin</p>
            </header>

            <section class="teams-page__intro" aria-labelledby="teams-page-title">
                <h1 id="teams-page-title">Alle teams. Eén overzicht.</h1>
                <p>Beheer organisaties, teambeheerders en toegang tot de gezondheidsmeter.</p>
            </section>
            <div class="Search">
                <input type="text" placeholder="Zoek op naam of e-mailadres…" id="SearchEmail">
                <button class="btn__small">+ Lid uitnodigen</button>
            </div>
            <div class="leden_area">
                <h1>Leden · #</h1>
                <div class="Leden">
                    <div>
                        <div class="categories">
                            <p>Naam</p>
                            <p>E-mail</p>
                            <p>Rol</p>
                            <p>Lidmaatschap</p>
                            <p>Actie</p>
                        </div>
                        <?php
                            
                            for ($i = 0; $i <= count($TestArrayUsers) - 1; $i++) {
                                echo "
                                    <div class='Elements' id='" . $i + 1 . "'>
                                        <p>" . $TestArrayUsers[$i][0] . "</p>
                                        <p>" . $TestArrayUsers[$i][1] . "</p>
                                        <p>" . $TestArrayUsers[$i][2] . "</p>
                                        <p>" . $TestArrayUsers[$i][3] . "</p>
                                        <p>" . $TestArrayUsers[$i][4] . "</p>
                                    </div>  
                                ";
                            }
                            echo "</div>
                            <div name='1' class='pagination'>
                                <p>1–5 van " . count($TestArrayUsers) . " leden<p>";
                                for ($i = 0; $i < count($TestArrayUsers) / 5; $i++) {
                                    echo "<input type='button' value=" . $i + 1 . " class='PageBtn'>";
                                }
                        ?>
                </div>
            </div>
            </div>
            <div class="invite">
                <h1>Samen deelnemen</h1>
                <button class="btn__invite">Genereer link</button>
                <p>Een lid verwijderen trekt alleen teamtoegang in. Persoonlijke gezondheidsgegevens blijven privé.</p>
                <p>Geen persoonlijke gezondheidsgegevens in deze lijst.</p>
            </div>
        </main>
    </div>
</body>
</html>

<script>
    const paginationButtonCount = document.querySelectorAll(".PageBtn").length;
    const pagination = document.querySelector(".pagination");

    let NOElements = 0

    document.querySelectorAll(".Elements").forEach(Element => {
        NOElements++;
    });

    document.querySelectorAll(".PageBtn").forEach(button => {
        button.addEventListener("click", event => {
            const clickedValue = event.currentTarget.value;
            pagination.setAttribute("name", event.currentTarget.value);

            for (let i = 0; i <= paginationButtonCount; i++) {
                if(clickedValue == i) {
                    PageShow = clickedValue * 5;
                    for(let i = 0; i <= NOElements; i++){
                        Element = document.getElementById(i + 1);
                        if (PageShow < 6) {
                            if (i + 1 > PageShow) {
                                Element.style.display = 'none';
                            } else {
                                Element.style.display = 'grid';
                            }
                        } else if (PageShow > 5) {
                            if (i + 1 <= PageShow - 5) {
                                Element.style.display = 'none';
                            } else if(i + 1 > PageShow) {
                                Element.style.display = 'none';
                            } else {
                                Element.style.display = 'grid';
                            }
                        }
                    }
                }
            }
        });
    });

    function myFunction() {
        for (let i = 0; i < NOElements + 1; i++) {
            Element = document.getElementById(i + 1);
            if (i + 1 >= 6) {
                Element.style.display = 'none';
                console.log("fucntion");
            }
        }
    }
    myFunction();
</script>