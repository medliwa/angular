const mysql = require('mysql2');

// Configuration XAMPP par défaut
const connection = mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: ''
});

connection.connect((err) => {
  if (err) {
    console.error('❌ Erreur de connexion à XAMPP (MySQL) :', err.message);
    console.log('Assurez-vous que le module MySQL est lancé dans le panneau de contrôle XAMPP.');
    process.exit(1);
  }

  console.log('✅ Connecté à MySQL.');

  connection.query('CREATE DATABASE IF NOT EXISTS atelier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci', (err) => {
    if (err) {
      console.error('❌ Erreur lors de la création de la base :', err.message);
      process.exit(1);
    }
    console.log('✅ Base de données "atelier" créée avec succès (ou existait déjà).');

    connection.query('USE atelier', (err) => {
      if (err) {
        console.error('❌ Erreur lors de la sélection de la base :', err.message);
        process.exit(1);
      }

      const createTableQuery = `
        CREATE TABLE IF NOT EXISTS ateliers (
          id INT AUTO_INCREMENT PRIMARY KEY,
          nom VARCHAR(255) NOT NULL,
          emailformateur VARCHAR(255) NOT NULL,
          nbrparticipant INT NOT NULL,
          status TINYINT(1) NOT NULL DEFAULT 1,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
      `;

      connection.query(createTableQuery, (err) => {
        if (err) {
          console.error('❌ Erreur lors de la création de la table :', err.message);
          process.exit(1);
        }
        console.log('✅ Table "ateliers" créée avec succès.');

        // Ajouter des données de test
        const insertDataQuery = `
          INSERT INTO ateliers (nom, emailformateur, nbrparticipant, status)
          SELECT * FROM (SELECT 'Atelier Angular', 'formateur@example.com', 20, 1) AS tmp
          WHERE NOT EXISTS (SELECT nom FROM ateliers WHERE nom = 'Atelier Angular') LIMIT 1
        `;

        connection.query(insertDataQuery, (err) => {
          if (err) {
            console.error('❌ Erreur lors de l\'insertion des données :', err.message);
          } else {
            console.log('✅ Données de test insérées.');
          }
          connection.end();
          console.log('🚀 Opération terminée !');
        });
      });
    });
  });
});
