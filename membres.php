<?php
include 'connexion.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Membres</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <h1>Membres</h1>
  <p><a href="ajouter_membre.php">Ajouter un membre</a> | <a href="index.php">Dashboard</a></p>

<?php
$sql = 'SELECT id_membre, nom, prenom, email, telephone, date_adhesion FROM membres ORDER BY id_membre';
$stid = oci_parse($conn, $sql);
oci_execute($stid);
echo "<table><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th><th>Date adhésion</th></tr>";
while ($row = oci_fetch_assoc($stid)) {
    echo "<tr>";
    echo "<td>{$row['ID_MEMBRE']}</td>";
    echo "<td>" . htmlentities($row['NOM']) . "</td>";
    echo "<td>" . htmlentities($row['PRENOM']) . "</td>";
    echo "<td>" . htmlentities($row['EMAIL']) . "</td>";
    echo "<td>" . htmlentities($row['TELEPHONE']) . "</td>";
    echo "<td>" . $row['DATE_ADHESION'] . "</td>";
    echo "</tr>";
}
echo "</table>";
?>

</div>
<script src="js/scripts.js"></script>
</body>
</html>
