<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'maquillage_moi';
$user = 'root'; 
$pass = '';     

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $type_service = $_POST['type_service'] ?? 'atelier en groupe';
    $lieu = $_POST['lieu'] ?? 'Maquillage & Moi';
    $adresse = null; // Pas nécessaire pour atelier fixe
    $date = $_POST['date'] ?? '';
    $message = "nombre de Participants : " . ($_POST['nbr_participants'] ?? '1') . "\n\n" . ($_POST['message'] ?? '');

    // Requête d'insertion
    // Vérifie si le service existe déjà dans la table
    $stmtService = $pdo->prepare("SELECT id FROM service WHERE type_service = ?");
    $stmtService->execute([$type_service]);
    $service = $stmtService->fetch(PDO::FETCH_ASSOC);

    if (!$service) {
        // Si le service n'existe pas, l'ajouter
        $stmtInsertService = $pdo->prepare("INSERT INTO service (type_service) VALUES (?)");
        $stmtInsertService->execute([$type_service]);
        $serviceId = $pdo->lastInsertId();
    } else {
        $serviceId = $service['id'];
    }
    $sql = "INSERT INTO client (nom, email, lieu, adresse_complement, date_souhaitee, message, id_service)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nom, $email, $lieu, $adresse, $date, $message, $serviceId]);

    // Confirmation visuelle
    echo "<script>alert('Réservation envoyée avec succès !'); window.location.href='index.html';</script>";
} else {
    echo "Méthode non autorisée.";
}
?>
