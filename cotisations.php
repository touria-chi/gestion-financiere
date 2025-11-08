<?php
include 'connexion.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_membre = intval($_POST['id_membre']);
    $montant = floatval($_POST['montant']);
    $mode = trim($_POST['mode']);

    $sql = 'BEGIN ajouter_cotisation(:id_membre, :montant, :mode); END;';
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ':id_membre', $id_membre);
    oci_bind_by_name($stid, ':montant', $montant);
    oci_bind_by_name($stid, ':mode', $mode);
    $ok = @oci_execute($stid);
    if ($ok) {
        $message = "Cotisation ajoutée.";
    } else {
        $e = oci_error($stid);
        $message = "Erreur : " . htmlentities($e['message']);
    }
}

// Lister cotisations
$listSql = 'SELECT c.id_cotisation, c.id_membre, c.montant, c.date_paiement, c.mode_paiement, m.nom, m.prenom
            FROM cotisations c
            LEFT JOIN membres m ON c.id_membre = m.id_membre
            ORDER BY c.date_paiement DESC';
$stid2 = oci_parse($conn, $listSql);
oci_execute($stid2);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cotisations</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h1>Cotisations</h1>
  <p><a href="index.php">Dashboard</a></p>
  <?php if ($message) echo "<p class='success'>".htmlentities($message)."</p>"; ?>

  <h2>Ajouter une cotisation</h2>
  <form method="post">
    <div class="form-row">
      <label>ID Membre</label>
      <input type="number" name="id_membre" required>
    </div>
    <div class="form-row">
      <label>Montant</label>
      <input type="number" name="montant" step="0.01" required>
    </div>
    <div class="form-row">
      <label>Mode de paiement</label>
      <input type="text" name="mode" required>
    </div>
    <button type="submit">Ajouter cotisation</button>
  </form>

  <h2>Liste des cotisations</h2>
  <table>
    <tr><th>ID</th><th>Membre</th><th>Montant</th><th>Date</th><th>Mode</th></tr>
    <?php while ($r = oci_fetch_assoc($stid2)) {
      $nomcomplet = trim($r['NOM'].' '.$r['PRENOM']);
      echo "<tr>";
      echo "<td>{$r['ID_COTISATION']}</td>";
      echo "<td>".htmlentities($nomcomplet)." (".$r['ID_MEMBRE'].")</td>";
      echo "<td>".number_format($r['MONTANT'],2)."</td>";
      echo "<td>".$r['DATE_PAIEMENT']."</td>";
      echo "<td>".htmlentities($r['MODE_PAIEMENT'])."</td>";
      echo "</tr>";
    } ?>
  </table>
</div>
<script src="js/scripts.js"></script>
</body>
</html>
