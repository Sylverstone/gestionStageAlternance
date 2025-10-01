<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/styleGrille.css">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css">
    <title>Gestion des modèles d'évaluation</title>
</head>
<body>
    <!--
    <form method="post">
    <section id="grille">
        <?php $lastSection = ""; ?>
        <?php $iter = 0 ?>
        <?php foreach($Grille as $grille) : ?>
            <?php if($lastSection == "") : ?>
                <?php include __DIR__ . "/../../Template/grille.php" ?>;
                <?php $lastSection = $grille["titre"] ?>
            <?php elseif($lastSection != $grille["titre"]) : ?>
                </tbody>
                <?php include __DIR__ . "/../../Template/tfoot.php" ?>
                </table>
                </section>
                <?php include __DIR__ . "/../../Template/grille.php" ?>;
                <?php $lastSection = $grille["titre"] ?>
            <?php else: ?>
                <?php include __DIR__ . "/../../Template/tr.php"?>;
                <?php if($iter == count($Grille) - 1) :?>
                    </tbody>
                    <?php include __DIR__ . "/../../Template/tfoot.php" ?>
                    </table>
                <?php endif ?>
            <?php endif; ?>
            
            <?php $iter++ ?>
        <?php endforeach; ?>
    </section>
    </form>
    -->
    <h1><?=$type?></h1>
    <form method="post">
        <section id="grille"> 
            <?php foreach($GrilleData as $sectionName => $datas) : ?>
                <table>
                    <thead>
                        <th>
                            <?=$sectionName?>
                        </th>
                    </thead>
                    <tbody>
                        <?php $iter = 0?>
                        <?php foreach($datas as $data) : ?>
                            <?php include __DIR__ . "/../../Template/tr.php"?>
                            <?php $iter++?>
                        <?php endforeach ?>
                    </tbody>
                    <?php include __DIR__ . "/../../Template/tfoot.php" ?>
                </table>
            <?php endforeach; ?>
            <button type="button" onclick="UpdateGrilleWithNewSection(event)">Add section</button>
            <button type="button" onclick="UpdateGrilleWithNewSection(event,false)">Remove section</button>
        </section>
    </form>
</body>
<script>
    

    let working = false;

    function UpdateGrilleWithNewSection(e, addSection = true)
    {
        if(working)
            return;

        if(!(e instanceof MouseEvent))
            return;

        const v = e.currentTarget;
        if(!(v instanceof HTMLElement))
            return;
        e.preventDefault();


        working = true;
        fetch(`/index.php?action=${addSection ? "addSection" : "rmSection"}&type=<?=$_GET["type"]?>`)
        .then(res => {
            console.log(res);
            return res.text();
        })
        .then(html => {
            document.querySelector("#grille").innerHTML = html;
        })
        .catch(e => console.log(e))
        .finally(working = false)

    }

    function UpdateSectionWithNewRows(e, addColumn = true)
    {
        if(working)
            return;

        if(!(e instanceof MouseEvent))
            return;

        const v = e.currentTarget;
        if(!(v instanceof HTMLElement))
            return;
        e.preventDefault();


        working = true;
        const sectionName = v.getAttribute("sectionName");

        fetch(`/index.php?action=${addColumn ? "addColumn" : "rmColumn"}&sectionName=${sectionName}&type=<?=$_GET["type"]?>`)
        .then(res => {
            console.log(res);
            return res.text();
        })
        .then(html => {
            document.querySelector("#grille").innerHTML = html;
        })
        .catch(e => console.log(e))
        .finally(working = false)

    }


    
</script>
</html>