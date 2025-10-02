
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/VIEWS/CSS/styleGrille.css">
    <link rel="stylesheet" href="/VIEWS/CSS/shared.css">
    <link rel="stylesheet" href="/VIEWS/CSS/ajout.css">
    <link rel="stylesheet" href="VIEWS/CSS/_navAdmin.css">    
    <link rel="stylesheet" href="VIEWS/CSS/nav.css">
    <title>Grille - $type</title>
</head>
<body>    
    <header>
        <?php $nav = true ?>
        <?php include __DIR__ . "/../../Template/nav.php" ?>
    </header>
    <main>
        <h1><?=$type?></h1>
        <form method="post">
            <input type="hidden" name="type" value="<?=$_GET["type"]?>" />
            <input type="hidden" name="modification" value="<?=$modification?>" />
            <input type="hidden" name="IdModeleEval" value="<?=$_SESSION["IdModele"]?>" />
            <section id="grille">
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
                                <?php include __DIR__ . "/../../Template/tr.php"?>
                                <?php $iter++?>
                            <?php endforeach ?>
                        </tbody>
                        <?php include __DIR__ . "/../../Template/tfoot.php" ?>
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
            </section>
            <!--<button type="button" onclick="resetGrille()">reset</button>-->

        </form>
    </main>
    
</body>
<script>

    const form = document.querySelector("form");

    form.onchange = () => {
        console.log("change")
    }

    async function submitGrille()
    {
        await save();
        form.submit();
    }

    function resetGrille()
    {
        console.log("fetch");
        fetch("/VIEWS/admin/gestiongrille/Utils/reset.php").then(e => window.location.href="");
    }

    function getBodyForm()
    {
        const form = document.querySelector("form");
        let sectionNames = [];
        let body = {};
        let i = 1;
        let currentSection = form.querySelector(`[name=SectionName${i}]`);
        while(currentSection instanceof HTMLInputElement)
        {
            body[currentSection.name] = currentSection.value;
            sectionNames.push(currentSection.value);
            i++;
            currentSection = form.querySelector(`[name=SectionName${i}]`);
        }

        sectionNames.forEach((v,id) => {
            let i = 1;
            let CritereName = form.querySelector(`[name='${id + 1}CritereEval${i}']`);
            let CritereDesc = form.querySelector(`[name='${id + 1}DescriptionCritereEval${i}']`);
            let CritereNoteMax = form.querySelector(`[name='${id + 1}NoteCritereEval${i}']`);

            while(CritereName instanceof HTMLTextAreaElement)
            {
                i++;
                body[CritereName.name] = `${CritereName.value}§${CritereDesc.value}§${CritereNoteMax.valueAsNumber}§${CritereName.getAttribute("IdCritere")}§${v}`;
                CritereName = form.querySelector(`[name='${id + 1}CritereEval${i}']`);
                CritereDesc = form.querySelector(`[name='${id + 1}DescriptionCritereEval${i}']`);
                CritereNoteMax = form.querySelector(`[name='${id + 1}NoteCritereEval${i}']`);
            }
        });

        return body;
    }

    /**Sauvegarde les élements du formulaire.
     * très utile quand on veut ajouter une colonne et ne pas supprimer les données actuelles
     */
    async function save()
    {

        body = getBodyForm();
        console.log(body);
        const res = await fetch("/VIEWS/admin/gestiongrille/Utils/save.php", {
            method : "POST",
            body : new URLSearchParams(body)
        })

        const text = await res.text();
    }

    ChangePoint();
    function ChangePoint()
    {
        const allInputPoint = document.querySelectorAll("input[type='number']");
        let points = 0;

        allInputPoint.forEach(v => {
            if(!(v instanceof HTMLInputElement))
                return;

            points += v.valueAsNumber;
        })

        const totalPoint = document.querySelector("#total");
        if(!(totalPoint instanceof HTMLElement))
            return;

        totalPoint.innerHTML = `${points}`;
    }

    let working = false;

    async function UpdateGrilleWithNewSection(e, addSection = true)
    {
        const v = e.currentTarget;
        await save();

        if(working)
            return;

        if(!(e instanceof MouseEvent))
            return;

        
        if(!(v instanceof HTMLElement))
            return;

        e.preventDefault();


        working = true;
        await fetch(`/VIEWS/admin/gestiongrille/Utils/${addSection ? "newSection.php" : "rmSection.php"}?type=<?=$_GET["type"]?>`)
        .then(res => {
            return res.text();
        })
        .then(html => {
            document.querySelector("#grille").innerHTML = html;
            ChangePoint();
        })
        .catch(e => console.log(e))
        .finally(() => working = false)
    }

    async function UpdateSectionWithNewRows(e, addColumn = true)
    {
        const v = e.currentTarget;
        const parent = v.parentElement.parentElement.parentElement.parentElement;

        console.log(parent);
        await save()
        
        if(working)
            return;

        if(!(e instanceof MouseEvent))
            return;
        
        if(!(v instanceof HTMLElement))
            return;
        e.preventDefault();

        working = true;
        
        if(!(parent instanceof HTMLElement))
            return;

        const input = parent.querySelectorAll("input")[0];


        try {
            const res = await fetch(`/VIEWS/admin/gestiongrille/Utils/${addColumn ? "newCritere.php" : "rmCritere.php"}`, {
                method : "POST",
                body : new URLSearchParams({ 
                                        sectionName : input.value, 
                                        type : <?=$_GET["type"]?>
                                        })
            });
            const html = await res.text();

            document.querySelector("#grille").innerHTML = html;
            ChangePoint();
        } catch (error) {
            console.log(error);
        }
        finally
        {
            working = false;
        }
    
    }
</script>
</html>