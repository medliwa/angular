<?php
/**
 * API REST CRUD Produits - à placer dans XAMPP (htdocs/angular-crud-api)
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

// GET liste ou détail
if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $stmt = $pdo->prepare('SELECT id, nom, description, prix, quantite FROM produits WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) {
            http_response_code(404);
            echo json_encode(['message' => 'Produit introuvable']);
            exit;
        }
        echo json_encode($row);
        exit;
    }
    $stmt = $pdo->query('SELECT id, nom, description, prix, quantite FROM produits ORDER BY id');
    echo json_encode($stmt->fetchAll());
    exit;
}

// POST créer
if ($method === 'POST') {
    $nom = trim($input['nom'] ?? '');
    $description = trim($input['description'] ?? '');
    $prix = (float) ($input['prix'] ?? 0);
    $quantite = (int) ($input['quantite'] ?? 0);
    if ($nom === '') {
        http_response_code(400);
        echo json_encode(['message' => 'Le nom est requis']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO produits (nom, description, prix, quantite) VALUES (?, ?, ?, ?)');
    $stmt->execute([$nom, $description, $prix, $quantite]);
    $id = (int) $pdo->lastInsertId();
    http_response_code(201);
    echo json_encode(['id' => $id, 'nom' => $nom, 'description' => $description, 'prix' => $prix, 'quantite' => $quantite]);
    exit;
}

// PUT modifier
if ($method === 'PUT') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['message' => 'ID invalide']);
        exit;
    }
    $nom = trim($input['nom'] ?? '');
    $description = trim($input['description'] ?? '');
    $prix = (float) ($input['prix'] ?? 0);
    $quantite = (int) ($input['quantite'] ?? 0);
    if ($nom === '') {
        http_response_code(400);
        echo json_encode(['message' => 'Le nom est requis']);
        exit;
    }
    $stmt = $pdo->prepare('UPDATE produits SET nom = ?, description = ?, prix = ?, quantite = ? WHERE id = ?');
    $stmt->execute([$nom, $description, $prix, $quantite, $id]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['message' => 'Produit introuvable']);
        exit;
    }
    echo json_encode(['id' => $id, 'nom' => $nom, 'description' => $description, 'prix' => $prix, 'quantite' => $quantite]);
    exit;
}

// DELETE
if ($method === 'DELETE') {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['message' => 'ID invalide']);
        exit;
    }
    $stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
    $stmt->execute([$id]);
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        echo json_encode(['message' => 'Produit introuvable']);
        exit;
    }
    http_response_code(204);
    exit;
}

http_response_code(405);
echo json_encode(['message' => 'Méthode non autorisée']);
