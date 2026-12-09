
<?php

// Connexion à la base de données bddArtotheque
try
{
    $bdd = new PDO('mysql:host=172.30.0.197;dbname=bddartotheque', 'arto', '50leil');
}
catch(Exception $e)
{
    die('Erreur : '.$e->getMessage());
}



