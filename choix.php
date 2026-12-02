<?php
require "formulaireDeConnexion.php";
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$date = $_POST['date'];
$filiere = $_POST['filiere'];
$niveau =$_POST['niveau'];
$ufr = $_POST['ufr'];
$diplome = $_POST['diplome'];

@$enregistrer = $_POST['enregistrer'];


if (isset($_POST['enregistrer'])){
	$n = "INSERT IGNORE INTO niveau(nomNiveau,diplome)
	VALUES ('$niveau','$diplome')";
$c1=mysqli_query($connexion,$n);
	$f = "INSERT IGNORE INTO filiere ( nomfiliere, ufr)
	VALUES ('$filiere','$ufr')";
$c2=mysqli_query($connexion,$f);
	
	$r = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT Nf FROM filiere WHERE nomfiliere= '$filiere'"));
	$nf = $r['Nf'];
	$r = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT Nn FROM niveau WHERE nomNiveau= '$niveau'"));
	$Nn = $r['Nn'];
	
	$e = "INSERT IGNORE INTO etudiant (prenom, nom, email,dateNaissance,Nf,Nn)
	VALUES ('$prenom','$nom','$email','$date','$nf','$Nn')";
$c=mysqli_query($connexion,$e);
if($c && $c1 && $c2){
echo "<br>INSERTION REUSSIE<br>";}
}

?>