<?php
/**
 * API REST CRUD Posts - XAMPP (htdocs/angular-crud-api)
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

try {
    $pdo = getConnection();
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Erreur connexion base de données: ' . $e->getMessage()]);
    exit;
}

function sendJsonError($msg, $code = 500) {
    http_response_code($code);
    echo json_encode(['message' => $msg]);
    exit;
}

try {
// GET liste ou détail
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $stmt = $pdo->prepare('SELECT id, titre, contenu, auteur FROM posts WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            sendJsonError('Post introuvable', 404);
        }
        echo json_encode($row);
        exit;
    }
    $stmt = $pdo->query('SELECT id, titre, contenu, auteur FROM posts ORDER BY id DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

// POST créer
if ($method === 'POST') {
    $titre = trim($input['titre'] ?? '');
    $contenu = trim($input['contenu'] ?? '');
    $auteur = trim($input['auteur'] ?? '');
    if ($titre === '') {
        sendJsonError('Le titre est requis', 400);
    }
    if ($auteur === '') {
        sendJsonError('L\'auteur est requis', 400);
    }
    $stmt = $pdo->prepare('INSERT INTO posts (titre, contenu, auteur) VALUES (?, ?, ?)');
    $stmt->execute([$titre, $contenu, $auteur]);
    $id = (int) $pdo->lastInsertId();
    http_response_code(201);
    echo json_encode(['id' => $id, 'titre' => $titre, 'contenu' => $contenu, 'auteur' => $auteur]);
    exit;
}

// PUT modifier
if ($method === 'PUT') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        sendJsonError('ID invalide', 400);
    }
    $titre = trim($input['titre'] ?? '');
    $contenu = trim($input['contenu'] ?? '');
    $auteur = trim($input['auteur'] ?? '');
    if ($titre === '') {
        sendJsonError('Le titre est requis', 400);
    }
    if ($auteur === '') {
        sendJsonError('L\'auteur est requis', 400);
    }
    $stmt = $pdo->prepare('UPDATE posts SET titre = ?, contenu = ?, auteur = ? WHERE id = ?');
    $stmt->execute([$titre, $contenu, $auteur, $id]);
    if ($stmt->rowCount() === 0) {
        sendJsonError('Post introuvable', 404);
    }
    echo json_encode(['id' => $id, 'titre' => $titre, 'contenu' => $contenu, 'auteur' => $auteur]);
    exit;
}

// DELETE
if ($method === 'DELETE') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        sendJsonError('ID invalide', 400);
    }
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        sendJsonError('Post introuvable', 404);
    }
    http_response_code(204);
    exit;
}
} catch (PDOException $e) {
    $msg = $e->getMessage();
    if (strpos($msg, "doesn't exist") !== false) {
        $msg .= ' — Exécutez http://localhost/angular-crud-api/install.php pour créer la table.';
    }
    sendJsonError('Erreur base de données: ' . $msg, 500);
}

http_response_code(405);
echo json_encode(['message' => 'Méthode non autorisée']);
