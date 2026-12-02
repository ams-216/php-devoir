<!DOCTYPEhtml>
<html>
<form method ="POST" action ="choix.php" >
<div>
<label for = "nom">Nom</label>
<input type = "text" name ="nom" required >
</div>
<div>
<label for = "prenom">prenom</label>
<input type = "text" name ="prenom" required >
</div>
<div>
<label for ="email">email</label>
<input type = "email" name ="email" required >
</div>
<div>
<label for = "date">date de naissance</label>
<input type = "date" name ="date" required >
</div>
<div>
<label for = "filiere">filiere</label>
<input type = "text" name ="filiere" required >
</div>
<div>
<label for = "ufr">ufr</label>
<input type = "text" name ="ufr" required >
</div>
<div>
<label for = "niveau">niveau</label>
<select name ="niveau" >
<option value="L1" > Licence1</option>
<option value="L2" >Licence2</option>
<option value="L3" >Licence3</option>
<option value="M1" >Master1</option>
<option value="M2" >Master2</option>
</select>

<label ><strong>niveau avec diplome à la fin:</strong></label>
<label >oui</label>
<input type ="radio" name="diplome" value="oui"required >
<label >non</label>
<input type ="radio" name="diplome" value="non" required>

</div>
<input type ="submit" name="enregistrer" value="enregistrer" >

</form>


</html>