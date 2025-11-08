<?php
// connexion.php
// Paramètres — adapte user/pass si besoin
$db_user = 'club_user';
$db_pass = 'club_pass';
$db_conn = 'localhost/orclpdb'; // host/service

// Connexion
$conn = oci_connect($db_user, $db_pass, $db_conn);
if (!$conn) {
    $e = oci_error();
    // Pour debug seulement ; en prod, logger et afficher un message générique
    die("Erreur de connexion Oracle : " . htmlentities($e['message']));
}
?>
