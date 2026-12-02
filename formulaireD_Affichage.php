<html>
<head>
<link rel="stylesheet" href="cp.css">
</head>

<body>
<?php
require "formulaireDeConnexion.php";

$e = mysqli_query($connexion, "SELECT e.nom ,e.prenom,e.email,e.matricule,e.dateNaissance,f.ufr,f.nomfiliere,n.nomNiveau,n.diplome FROM etudiant e 
LEFT JOIN filiere f ON e.Nf = f.Nf
LEFT JOIN niveau n ON e.Nn = n.Nn " );


$z = mysqli_num_rows($e);

if($z>0){
	echo "<table>";
	echo "<th> prenom </th><th> nom </th><th> matricule </th><th> date de naissance </th><th> email </th><th> filiere </th><th> niveau </th><th> avec diplome </th><th> ufr </th>";
	
while($tab = mysqli_fetch_array($e) ){
echo "<tr><td>" .$tab['prenom']."</td>";
echo "<td>".$tab['nom']."</td>";
echo "<td>".$tab['matricule']."</td>";
echo "<td>".$tab['dateNaissance']."</td>";
echo "<td>".$tab['email']."</td>";
echo "<td>".$tab['nomfiliere']."</td>";
echo "<td>".$tab['nomNiveau']."</td>";
echo "<td>".$tab['diplome']."</td>";
echo "<td>".$tab['ufr']."</td></tr>";
}
echo "</table>";}else {
        echo "Aucun étudiant enregistré.";
    }
	?>

</body>

</html>