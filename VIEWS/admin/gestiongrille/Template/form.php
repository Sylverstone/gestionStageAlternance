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
                <aside id="button-field">
                    <section class="button-section">
                        <div id="section-management">
                            <button type="button" onclick="UpdateGrilleWithNewSection(event)" <?=count($GrilleData) >= 3 ? "disabled" : ""?>>Ajouter section</button>
                            <button type="button" onclick="UpdateGrilleWithNewSection(event,false)" <?=count($GrilleData) <= 1 ? "disabled" : ""?>>Retirer section</button>
                        </div>
                        <div id="save-management">
                            <button type="button" onclick="submitGrille()">Valider</button>
                            <button type="button" onclick="resetGrille()">Reinitialiser</button>
                        </div>
                    </section>
                    <table id="totalTable">
                        <thead>
                            <th>Note maximal</th>
                        </thead>
                        <tbody>
                            <tr>
                                <th id="total">0</th>
                            </tr>
                        </tbody>
                    </table>                
                </aside>