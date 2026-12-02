<?php
$connexion = mysqli_connect( "127.0.0.1","root","","gestion_etudiants");
if($connexion){
	echo "connexion reussie";
}else{echo "echec";}
?>