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
    $type_service = $_POST['type_service'] ?? ''; // ou 'atelier', 'evenement', selon la page
    $lieu = $_POST['lieu'] ?? '';
    $adresse = ($lieu === 'autre') ? ($_POST['adresse'] ?? '') : null;
    $date = $_POST['date'] ?? '';
    $message = $_POST['message'] ?? '';

    // Insertion en BDD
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

    // Message de confirmation visuel
    echo "<script>alert('Votre réservation a bien été enregistrée.'); window.location.href='index.html';</script>";
} else {
    echo "Méthode non autorisée.";
}
?>
