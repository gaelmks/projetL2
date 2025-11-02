<?php
$host = 'localhost';
$dbname = 'maquillage_moi';
$user = 'root';
$pass = ''; // ou ton mot de passe MySQL

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
$reservations = $pdo->query("SELECT * FROM reservations ORDER BY date_envoi ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <title>Admin – Réservations</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>
  <h1>Liste des Réservations</h1>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nom</th><th>Email</th><th>Service</th><th>Lieu</th><th>Adresse</th><th>Date</th><th>Message</th><th>Soumis le</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($reservations as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['nom']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= $r['type_service'] ?></td>
        <td><?= $r['lieu'] ?></td>
        <td><?= htmlspecialchars($r['adresse_complement']) ?></td>
        <td><?= $r['date_souhaitee'] ?></td>
        <td><?= nl2br(htmlspecialchars($r['message'])) ?></td>
        <td><?= $r['date_envoi'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
