<?php $sectionId = 1;
foreach($GrilleData as $sectionName => $datas) : ?>
    <table>
        <thead>
            <th>
                <input type="text" name="SectionName<?=$sectionId?>" value="<?=$sectionName?>"/>
            </th>
        </thead>
        <tbody>
            <?php $iter = 1?>
            <?php foreach($datas as $data) : ?>
                <?php include __DIR__ . "/../../../Template/tr.php"?>
                <?php $iter++?>
            <?php endforeach ?>
        </tbody>
        <?php include __DIR__ . "/../../../Template/tfoot.php" ?>
    </table>
    <?php $sectionId++; ?>
<?php endforeach; ?>
<button type="button" onclick="UpdateGrilleWithNewSection(event)" <?=count($GrilleData) >= 3 ? "disabled" : ""?>>Add section</button>
<button type="button" onclick="UpdateGrilleWithNewSection(event,false)" <?=count($GrilleData) <= 1 ? "disabled" : ""?>>Remove section</button>
<button type="button" onclick="save()">Enregistrer</button>
<button type="button" onclick="submit()">Validée</button>