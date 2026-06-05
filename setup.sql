-- Créer la base de données
CREATE DATABASE IF NOT EXISTS mon_blog CHARACTER SET utf8 COLLATE utf8_general_ci;
USE mon_blog;

-- Table articles
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table admin
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Compte admin par défaut : admin / admin123
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Le mot de passe ci-dessus est le hash bcrypt de "password"
-- Pour générer le vôtre : password_hash('votre_mot_de_passe', PASSWORD_BCRYPT)
