<?php

function ouvrirBase(): PDO
{
    static $pdo;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=127.0.0.1;port=3307;dbname=bdcours;charset=utf8mb4',
            'root',
            '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
    return $pdo;
}

function preparerBaseChatbot(): PDO
{
    $pdo = ouvrirBase();
    try {
        $pdo->query('SELECT proprietaire FROM conversations LIMIT 0');
        $pdo->query('SELECT conversation_id FROM messages LIMIT 0');
        return $pdo;
    } catch (PDOException $e) {
        if (!in_array($e->getCode(), ['42S02', '42S22'], true)) {
            throw $e;
        }
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS conversations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255),
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        proprietaire CHAR(64) NULL,
        INDEX idx_conversations_proprietaire (proprietaire, id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Une base qui contient déjà les tables du TP doit garder ses données.
    if (!$pdo->query("SHOW COLUMNS FROM conversations LIKE 'proprietaire'")->fetch()) {
        try {
            $pdo->exec('ALTER TABLE conversations ADD proprietaire CHAR(64) NULL,
                ADD INDEX idx_conversations_proprietaire (proprietaire, id)');
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? null) !== 1060) {
                throw $e;
            }
        }
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        conversation_id INT NOT NULL,
        role ENUM('user', 'assistant') NOT NULL,
        contenu TEXT NOT NULL,
        date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    return $pdo;
}
