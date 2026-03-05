<?php
/**
 * API REST CRUD Ateliers - XAMPP (htdocs/angular-crud-api)
 * Méthodes : GET (liste + détail), POST, PUT, DELETE
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

function sendJsonError($msg, $code = 500) {
    http_response_code($code);
    echo json_encode(['message' => $msg]);
    exit;
}

try {
    $pdo = getConnection();
} catch (PDOException $e) {
    sendJsonError('Erreur connexion base de données: ' . $e->getMessage(), 500);
}

try {
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $id = (int) $_GET['id'];
            $stmt = $pdo->prepare('SELECT id, nom, emailformateur, nbrparticipant, status FROM ateliers WHERE id = ?');
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            if (!$row) {
                sendJsonError('Atelier introuvable', 404);
            }
            $row['status'] = (bool) $row['status'];
            echo json_encode($row);
            exit;
        }

        $stmt = $pdo->query('SELECT id, nom, emailformateur, nbrparticipant, status FROM ateliers ORDER BY id DESC');
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['status'] = (bool) $r['status'];
        }
        echo json_encode($rows);
        exit;
    }

    if ($method === 'POST') {
        $nom = trim($input['nom'] ?? '');
        $email = trim($input['emailformateur'] ?? '');
        $nbr = (int) ($input['nbrparticipant'] ?? 0);
        $status = isset($input['status']) ? (int) ((bool) $input['status']) : 1;

        if ($nom === '') sendJsonError('nom: obligatoire', 400);
        if (mb_strlen($nom) < 5) sendJsonError('nom: minimum 5 caractères', 400);
        if ($email === '') sendJsonError('emailformateur: obligatoire', 400);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendJsonError('emailformateur: format invalide', 400);
        if ($nbr <= 15) sendJsonError('nbrparticipant: doit être > 15', 400);

        $stmt = $pdo->prepare('INSERT INTO ateliers (nom, emailformateur, nbrparticipant, status) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nom, $email, $nbr, $status]);
        $id = (int) $pdo->lastInsertId();
        http_response_code(201);
        echo json_encode(['id' => $id, 'nom' => $nom, 'emailformateur' => $email, 'nbrparticipant' => $nbr, 'status' => (bool) $status]);
        exit;
    }

    if ($method === 'PUT') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($id <= 0) sendJsonError('ID invalide', 400);

        $nom = trim($input['nom'] ?? '');
        $email = trim($input['emailformateur'] ?? '');
        $nbr = (int) ($input['nbrparticipant'] ?? 0);
        $status = isset($input['status']) ? (int) ((bool) $input['status']) : 1;

        if ($nom === '') sendJsonError('nom: obligatoire', 400);
        if (mb_strlen($nom) < 5) sendJsonError('nom: minimum 5 caractères', 400);
        if ($email === '') sendJsonError('emailformateur: obligatoire', 400);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) sendJsonError('emailformateur: format invalide', 400);
        if ($nbr <= 15) sendJsonError('nbrparticipant: doit être > 15', 400);

        $stmt = $pdo->prepare('UPDATE ateliers SET nom = ?, emailformateur = ?, nbrparticipant = ?, status = ? WHERE id = ?');
        $stmt->execute([$nom, $email, $nbr, $status, $id]);
        if ($stmt->rowCount() === 0) {
            sendJsonError('Atelier introuvable', 404);
        }
        echo json_encode(['id' => $id, 'nom' => $nom, 'emailformateur' => $email, 'nbrparticipant' => $nbr, 'status' => (bool) $status]);
        exit;
    }

    if ($method === 'DELETE') {
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        if ($id <= 0) sendJsonError('ID invalide', 400);

        $stmt = $pdo->prepare('DELETE FROM ateliers WHERE id = ?');
        $stmt->execute([$id]);
        if ($stmt->rowCount() === 0) {
            sendJsonError('Atelier introuvable', 404);
        }
        http_response_code(204);
        exit;
    }
} catch (PDOException $e) {
    $msg = $e->getMessage();
    if (strpos($msg, "doesn't exist") !== false) {
        $msg .= ' — Exécutez http://localhost/angular-crud-api/install.php pour créer la base/table.';
    }
    sendJsonError('Erreur base de données: ' . $msg, 500);
}

sendJsonError('Méthode non autorisée', 405);

