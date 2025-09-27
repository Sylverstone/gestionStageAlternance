<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="/VIEWS/CSS/Page_C_Grilles/portfolio.css">
    <link rel="stylesheet" href="/VIEWS/CSS/nav.css">
    <title>Présentation du portfolio</title>
</head>
<body>
    <header>
        <?php include __DIR__ . "/../../Template/nav.php"; ?>
    </header>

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
                </table>
                </section>
                <?php include __DIR__ . "/../../Template/grille.php" ?>;
                <?php $lastSection = $grille["titre"] ?>
            <?php else: ?>
                <?php include __DIR__ . "/../../Template/tr.php"?>;
                <?php if($iter == count($Grille) - 1) :?>
                    </tbody>
                    </table>
                <?php endif ?>
            <?php endif; ?>
            
            <?php $iter++ ?>
        <?php endforeach; ?>
    </section>
</form>

</body>
</html>