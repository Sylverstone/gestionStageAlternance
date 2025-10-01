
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
                <?php include __DIR__ . "/../../../Template/tr.php"?>
                <?php $iter++?>
            <?php endforeach ?>
        </tbody>
        <?php include __DIR__ . "/../../../Template/tfoot.php" ?>
    </table>
<?php endforeach; ?>
<button type="button" onclick="UpdateGrilleWithNewSection(event)">Add section</button>
<button type="button" onclick="UpdateGrilleWithNewSection(event,false)">Remove section</button>