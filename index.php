<?php
include 'connexion.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard - Club</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
  <header>
    <h1>Tableau de bord - Club</h1>
    <nav>
      <a href="index.php">Dashboard</a>
      <a href="membres.php">Membres</a>
      <a href="cotisations.php">Cotisations</a>
      <a href="depenses.php">Dépenses</a>
    </nav>
  </header>

<?php
// Récupérer le solde (on attend qu'il y ait une ligne dans solde_club)
$sql = 'SELECT total_cotisations, total_depenses, solde_final, date_maj FROM solde_club WHERE id_solde = (SELECT MIN(id_solde) FROM solde_club)';
$stid = oci_parse($conn, $sql);
oci_execute($stid);
$row = oci_fetch_assoc($stid);
if ($row) {
    echo "<h2>Solde actuel : " . number_format($row['SOLDE_FINAL'], 2) . " </h2>";
    echo "<p>Total cotisations : " . number_format($row['TOTAL_COTISATIONS'],2) . " — Total dépenses : " . number_format($row['TOTAL_DEPENSES'],2) . "</p>";
    echo "<p>Dernière mise à jour : " . $row['DATE_MAJ'] . "</p>";
} else {
    echo "<p class='error'>Aucune ligne dans solde_club — insère la ligne initiale.</p>";
}
?>

</div>
<script src="js/scripts.js"></script>
</body>
</html>
