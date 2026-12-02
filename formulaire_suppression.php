<!DOCTYPEhtml>
<html>
<header>
<meta charset = "utf-8">
</head>
<body>
<form method ="post">

<div>
<label for = "id">id</label>
<input type = "number" name ="matricule" required >
</div>

<input type ="submit" name="valider" value="valider" >
</form>
</html>
<?php
if(isset($_POST['valider'])){
$matricule = $_POST['matricule'];
 require "formulaireDeConnexion.php";
 $r = mysqli_fetch_assoc(mysqli_query($connexion,"SELECT Nf , Nn FROM etudiant WHERE matricule = '$matricule'"));
		$nf = $r['Nf'];
		$nn = $r['Nn'];
		$a ="DELETE FROM filiere WHERE Nf = '$nf'";
		$b = "DELETE FROM niveau WHERE Nn = '$nn'";

$s = mysqli_query($connexion,"DELETE FROM etudiant WHERE matricule = '$matricule'");
		$s = mysqli_query($connexion,$a);
		$s = mysqli_query($connexion,$b);
 //if($s){echo "etudiant supprimé";}
 echo "$nf . $nn";
 
 
}

?>