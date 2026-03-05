<?php
/**
 * Script d'installation : crée la base atelier + table ateliers + triggers.
 * À ouvrir une fois : http://localhost/angular-crud-api/install.php
 */
header('Content-Type: text/html; charset=utf-8');

$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS atelier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE atelier");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS ateliers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nom VARCHAR(255) NOT NULL,
            emailformateur VARCHAR(255) NOT NULL,
            nbrparticipant INT NOT NULL,
            status TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Triggers (valident les contraintes côté DB)
    $pdo->exec("DROP TRIGGER IF EXISTS bi_ateliers_validate");
    $pdo->exec("DROP TRIGGER IF EXISTS bu_ateliers_validate");

    $pdo->exec("
        CREATE TRIGGER bi_ateliers_validate
        BEFORE INSERT ON ateliers
        FOR EACH ROW
        BEGIN
            IF NEW.nom IS NULL OR CHAR_LENGTH(TRIM(NEW.nom)) < 5 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nom: minimum 5 caractères (obligatoire)';
            END IF;
            IF NEW.emailformateur IS NULL OR TRIM(NEW.emailformateur) = '' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: obligatoire';
            END IF;
            IF NEW.emailformateur IS NOT NULL AND NEW.emailformateur NOT REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: format invalide';
            END IF;
            IF NEW.nbrparticipant IS NULL OR NEW.nbrparticipant <= 15 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nbrparticipant: doit être > 15';
            END IF;
            IF NEW.status IS NULL THEN
                SET NEW.status = 1;
            END IF;
            IF NEW.status NOT IN (0, 1) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'status: doit être true/false';
            END IF;
        END
    ");

    $pdo->exec("
        CREATE TRIGGER bu_ateliers_validate
        BEFORE UPDATE ON ateliers
        FOR EACH ROW
        BEGIN
            IF NEW.nom IS NULL OR CHAR_LENGTH(TRIM(NEW.nom)) < 5 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nom: minimum 5 caractères (obligatoire)';
            END IF;
            IF NEW.emailformateur IS NULL OR TRIM(NEW.emailformateur) = '' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: obligatoire';
            END IF;
            IF NEW.emailformateur IS NOT NULL AND NEW.emailformateur NOT REGEXP '^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\\.[A-Za-z]{2,}$' THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'emailformateur: format invalide';
            END IF;
            IF NEW.nbrparticipant IS NULL OR NEW.nbrparticipant <= 15 THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'nbrparticipant: doit être > 15';
            END IF;
            IF NEW.status IS NULL THEN
                SET NEW.status = 1;
            END IF;
            IF NEW.status NOT IN (0, 1) THEN
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'status: doit être true/false';
            END IF;
        END
    ");

    // Données de test si table vide
    $count = $pdo->query("SELECT COUNT(*) FROM ateliers")->fetchColumn();
    if ((int)$count === 0) {
        $pdo->exec("
            INSERT INTO ateliers (nom, emailformateur, nbrparticipant, status) VALUES
            ('Atelier Angular', 'formateur@example.com', 20, 1),
            ('Atelier MySQL', 'mysql.trainer@example.com', 30, 1)
        ");
    }

    echo '<h1 style="color:green;">Installation réussie</h1>';
    echo '<p>La base <strong>atelier</strong> et la table <strong>ateliers</strong> ont été créées.</p>';
    echo '<p><a href="api/ateliers.php">Tester l\'API ateliers</a></p>';
    echo '<p><small>Vous pouvez supprimer ce fichier install.php pour des raisons de sécurité.</small></p>';
} catch (PDOException $e) {
    echo '<h1 style="color:red;">Erreur</h1>';
    echo '<p>Vérifiez que MySQL (XAMPP) est démarré.</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
