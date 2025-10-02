<table>
    <thead>
        <tr>
            <th colspan="3" class="section-title"><?=$grille["titre"]?> (<?= $this->m_gridModel->getSectionNoteMax($Grille,$grille["IdSection"]) ?> pts)</th>
        </tr>
    </thead>
    <tbody>
    <?php include __DIR__ . "/tr2.php"; ?>