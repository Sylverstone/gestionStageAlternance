<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/_navAdmin.css" >
    <link rel="stylesheet" href="/VIEWS/CSS/diffuse.css" >
    <title>gestion des diffusion</title>
</head>
    <body>
        <?php $nav = true; ?>
        <?php include __DIR__ . "/../Template/nav.php"; ?>
        <main>
            <section id="top-soutenances">
                <aside>
                    <h2>Les grilles a diffuser</h2>
                    <table id="soutenance-to-diffuse">
                        <thead>
                            <tr>
                                <th>
                                    Candidat
                                </th>
                                <th>
                                    Tuteur
                                </th>
                                <th>
                                    Second
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($EvalWhoCanBeDiffuse as $key => &$value) :?>
                                <tr>
                                    <td><?=$value["candidat"]?></td>
                                    <td><?=$value["Tuteur"]?></td>
                                    <td><?=$value["Second"]?></td>
                                    <td><button class="action-btn">Diffuser</button></td>
                                </tr>
                                
                            <?php endforeach ; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td><button class="action-btn">Diffuser tout</button></td>
                            </tr>
                        </tfoot>
                    </table>
                </aside>
                <aside>
                    <h2>Les grilles en retard</h2>
                    <table id="soutenance-late">
                        <thead>
                            <tr>
                                <th>Candidat</th>
                                <th>Tuteur</th>
                                <th>Second</th>
                                <th>Fait le</th>
                            </tr>                        
                        </thead>
                        <tbody>
                            <?php foreach($PastSoutenanceSaisie as $key => &$value) :?>
                                <tr>
                                    <td><?=$value["candidat"]?></td>
                                    <td><?=$value["Tuteur"]?></td>
                                    <td><?=$value["Second"]?></td>
                                    <td><?=$value["date"]?></td>
                                </tr>
                                
                            <?php endforeach ; ?>
                        </tbody>
                    </table>
                </aside>
            </section>
            <section id="bottom-soutenances">
                <table id="soutenance-finish">
                    <thead>
                            <tr>
                                <th>Candidat</th>
                                <th>Tuteur</th>
                                <th>Second</th>
                                <th>Note stage</th>
                                <th>Note portfolio</th>
                                <th>Note anglais</th>
                            </tr>                            
                    </thead>
                    <?php foreach($PastSoutenanceRemontee as $key => &$value) :?>
                        <tr>
                            <td><?=$value["candidat"]?></td>
                            <td><?=$value["Tuteur"]?></td>
                            <td><?=$value["Second"]?></td>
                            <td><?=$value["noteStage"] . "/" . $value["noteMaxStage"]?></td>
                            <td><?=$value["notePortfolio"] . "/" . $value["noteMaxPortfolio"]?></td>
                            <td><?=$value["noteAnglais"] ? $value["noteAnglais"] . "/" . $value["noteMaxAnglais"] : "non"?></td>
                            <td>
                                <button class="action-btn" onclick="unblock(<?=$value['IdEtudiant']?>)">Débloquer</button>
                                <button class="action-btn" onclick="dowload_csv(<?=$value['IdEtudiant']?>)">Télécharger</button>
                            </td>
                        </tr>
                        
                    <?php endforeach ; ?>
                </table>
            </section>
        </main>

    </body>
    <script>
        async function dowload_csv(id)
        {
            window.location.href="?action=getCSV&IdEtudiant=" + id;
        }

        function unblock(idEtudiant)
        {
            window.location.href='?action=DebloqueGrille&IdEtudiant=' + idEtudiant;
        }
    </script>
</html>