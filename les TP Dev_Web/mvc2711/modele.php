<?php

require_once __DIR__ . '/database.php';

function ajouter($nom,$prenom,$email,$motdepasse)
{
$conx = ouvrirBase();
$pass = password_hash($motdepasse,PASSWORD_DEFAULT);
$req=$conx->prepare("INSERT INTO utilisateurs(nom,prenom,email,mot_de_passe) VALUES(?,?,?,?)");
$req->execute(array($nom,$prenom,$email,$pass));
}
function lister()
{
    $conx = ouvrirBase();
    $req = $conx->prepare("select * from utilisateurs");
    $req->execute();
    $usrs = $req->fetchAll();
    return $usrs;
}

function rechercher($id)
{
    $conx = ouvrirBase();
$req = $conx->prepare("select * from utilisateurs where id = ?");
    $req->execute(array($id));
    $usr = $req->fetch();
    return $usr;
}
function modifier($id,$nom,$prenom,$email,$motdepasse)
{
    $conx = ouvrirBase();
    if(!empty($motdepasse))
    {
        $pass = password_hash($motdepasse,PASSWORD_DEFAULT);
        $req = $conx->prepare("UPDATE utilisateurs SET nom=?, prenom=?, email=?, mot_de_passe=? WHERE id=?");
        $req->execute(array($nom,$prenom,$email,$pass,$id));
    }
    else
    {
        $req = $conx->prepare("UPDATE utilisateurs SET nom=?, prenom=?, email=? WHERE id=?");
        $req->execute(array($nom,$prenom,$email,$id));
    }
}
function supprimer($id)
{
    $conx = ouvrirBase();
    $req = $conx->prepare("DELETE FROM utilisateurs WHERE id=?");
    $req->execute(array($id));
}


function creerConversation(PDO $pdo, string $proprietaire, string $question): int
{
    $titre = preg_replace('/\s+/u', ' ', $question);
    $titre = mb_strimwidth($titre, 0, 70, '…', 'UTF-8');
    $stmt = $pdo->prepare('INSERT INTO conversations (titre, proprietaire) VALUES (?, ?)');
    $stmt->execute([$titre, $proprietaire]);
    return (int) $pdo->lastInsertId();
}

function listerConversations(PDO $pdo, string $proprietaire): array
{
    $stmt = $pdo->prepare('SELECT id, titre FROM conversations WHERE proprietaire = ? ORDER BY id DESC');
    $stmt->execute([$proprietaire]);
    return $stmt->fetchAll();
}

function trouverConversation(PDO $pdo, int $id, string $proprietaire): ?array
{
    $stmt = $pdo->prepare('SELECT id, titre FROM conversations WHERE id = ? AND proprietaire = ?');
    $stmt->execute([$id, $proprietaire]);
    return $stmt->fetch() ?: null;
}

function enregistrerMessage(PDO $pdo, int $id, string $role, string $contenu): void
{
    $stmt = $pdo->prepare('INSERT INTO messages (conversation_id, role, contenu) VALUES (?, ?, ?)');
    $stmt->execute([$id, $role, $contenu]);
}

function historiqueConversation(PDO $pdo, int $id, bool $recent = false): array
{
    $sql = 'SELECT role, contenu FROM messages WHERE conversation_id = ?';
    // L’interface affiche tout. Gemini reçoit les 20 derniers messages.
    $sql .= $recent ? ' ORDER BY id DESC LIMIT 20' : ' ORDER BY id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $messages = $stmt->fetchAll();
    return $recent ? array_reverse($messages) : $messages;
}
