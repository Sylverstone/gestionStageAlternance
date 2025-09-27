<section>
    <table>
        <thead>
            <tr>
                <th>
                    <input placeholder="Nom section" maxlength="40" name="SectionName<?=$iter?>" value="<?=$grille["titre"]?>">
                </th>
            </tr>
        </thead>
        <tbody>
        <?php include __DIR__ . "/tr.php"; ?>