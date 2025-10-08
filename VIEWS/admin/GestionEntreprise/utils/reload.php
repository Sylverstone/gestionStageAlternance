<div class="name-field">
    <label for="nom">Nom</label>
    <input id="nom" name="nom" type="text"  placeholder="Mediahouse" value="<?=$entreprise["nom"]?>" required/>
</div>
<div class="ville-field">
    <label for="ville">Ville</label>
    <input id="ville" name="ville" type="text" placeholder="Le moule" value="<?=$entreprise["villeE"]?>" required />
</div>
<div class="codePostal-field">
    <label for="codePostal">Code postal</label>
    <input id="codePostal" name="codePostal" type="number" value="<?=$entreprise["codePostal"]?>" placeholder="97160" min="0" required/>
</div>