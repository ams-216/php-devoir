<!DOCTYPEhtml>
<html>

<form method="post">
<h1>donner les modifications</h1>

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
<option value="L1" >Licence1</option>
<option value="L2" >Licence2</option>
<option value="L3" >Licence3</option>
<option value="M1" >Master1</option>
<option value="M2" >Master2</option>
</select>

<label ><strong>niveau avec diplome à la fin:</strong></label>
<label >oui</label>
<input type ="radio" name="diplome" value="oui" required >
<label >non</label>
<input type ="radio" name="diplome" value="non" required >

</div>
<div>
<label for = "id">id</label>
<input type = "number" name ="id" required >
</div>

<input type ="submit" name="modifier" value="modifier" >
</form>
</html>
<?PHP
require "formulaireDeConnexion.php";

	
	if(isset($_POST['modifier'])){
		$nom=$_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$date = $_POST['date'];
$filiere = $_POST['filiere'];
$niveau =$_POST['niveau'];
$ufr = $_POST['ufr'];
$diplome = $_POST['diplome'];
$id =$_POST['id'];
		
		$mn = "INSERT IGNORE INTO niveau(nomNiveau,diplome)
	VALUES ('$niveau','$diplome')";
		$mf = "INSERT IGNORE INTO filiere(nomfiliere,ufr)
	VALUES ('$filiere','$ufr')";
		
		$m2=mysqli_query($connexion,$mn);
		$m3=mysqli_query($connexion,$mf);
		$r = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT Nf FROM filiere WHERE nomfiliere= '$filiere'"));
	$nf = $r['Nf'];
	$r = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT Nn FROM niveau WHERE nomNiveau= '$niveau'"));
	$nn = $r['Nn'];
		
		$me = "UPDATE etudiant SET nom = '$nom' , prenom = '$prenom', email ='$email' ,dateNaissance = '$date' ,Nf = '$nf', Nn = '$nn' WHERE matricule ='$id';";
		$m1=mysqli_query($connexion,$me);
		if($m1 && $m2 && $m3){echo "modifications reussie" ;}
		;
		
	}


?>