<?php
include 'connexion.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = strtoupper(trim($_POST['nom']));
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['telephone']);

    // Simple validation
    if ($nom === '' || $prenom === '') {
        $message = "Nom et prénom requis.";
    } else {
        $sql = 'INSERT INTO membres (nom, prenom, email, telephone, date_adhesion) VALUES (:nom, :prenom, :email, :tel, SYSDATE)';
        $stid = oci_parse($conn, $sql);
        oci_bind_by_name($stid, ':nom', $nom);
        oci_bind_by_name($stid, ':prenom', $prenom);
        oci_bind_by_name($stid, ':email', $email);
        oci_bind_by_name($stid, ':tel', $tel);
        $r = @oci_execute($stid, OCI_COMMIT_ON_SUCCESS);
        if ($r) {
            $message = "Membre ajouté avec succès.";
        } else {
            $e = oci_error($stid);
            $message = "Erreur : " . htmlentities($e['message']);
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Ajouter membre</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<div class="container">
  <h1>Ajouter un membre</h1>
  <p><a href="membres.php">Retour à la liste</a></p>

  <?php if ($message) echo "<p class='success'>".htmlentities($message)."</p>"; ?>

  <form method="post">
    <div class="form-row">
      <label>Nom</label>
      <input type="text" name="nom" required>
    </div>
    <div class="form-row">
      <label>Prénom</label>
      <input type="text" name="prenom" required>
    </div>
    <div class="form-row">
      <label>Email</label>
      <input type="text" name="email">
    </div>
    <div class="form-row">
      <label>Téléphone</label>
      <input type="text" name="telephone">
    </div>
    <button type="submit">Ajouter</button>
  </form>
</div>
<script src="js/scripts.js"></script>
</body>
</html>
