<?php
include 'connexion.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle']);
    $montant = floatval($_POST['montant']);
    $categorie = trim($_POST['categorie']);

    $sql = 'BEGIN ajouter_depense(:libelle, :montant, :categorie); END;';
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':libelle', $libelle);
    oci_bind_by_name($stid, ':montant', $montant);
    oci_bind_by_name($stid, ':categorie', $categorie);
    $ok = @oci_execute($stid);
    if ($ok) {
        $message = "Dépense ajoutée.";
    } else {
        $e = oci_error($stid);
        $message = "Erreur : " . htmlentities($e['message']);
    }
}

// Lister dépenses
$listSql = 'SELECT id_depense, libelle, montant, date_depense, categorie FROM depenses ORDER BY date_depense DESC';
$stid2 = oci_parse($conn, $listSql);
oci_execute($stid2);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Dépenses</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h1>Dépenses</h1>
  <p><a href="index.php">Dashboard</a></p>
  <?php if ($message) echo "<p class='success'>".htmlentities($message)."</p>"; ?>

  <h2>Ajouter une dépense</h2>
  <form method="post">
    <div class="form-row">
      <label>Libellé</label>
      <input type="text" name="libelle" required>
    </div>
    <div class="form-row">
      <label>Montant</label>
      <input type="number" name="montant" step="0.01" required>
    </div>
    <div class="form-row">
      <label>Catégorie</label>
      <input type="text" name="categorie" required>
    </div>
    <button type="submit">Ajouter dépense</button>
  </form>

  <h2>Liste des dépenses</h2>
  <table>
    <tr><th>ID</th><th>Libellé</th><th>Montant</th><th>Date</th><th>Catégorie</th></tr>
    <?php while ($r = oci_fetch_assoc($stid2)) {
      echo "<tr>";
      echo "<td>{$r['ID_DEPENSE']}</td>";
      echo "<td>".htmlentities($r['LIBELLE'])."</td>";
      echo "<td>".number_format($r['MONTANT'],2)."</td>";
      echo "<td>".$r['DATE_DEPENSE']."</td>";
      echo "<td>".htmlentities($r['CATEGORIE'])."</td>";
      echo "</tr>";
    } ?>
  </table>
</div>
<script src="js/scripts.js"></script>
</body>
</html>
