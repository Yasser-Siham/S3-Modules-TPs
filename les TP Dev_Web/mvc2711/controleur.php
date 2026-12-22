<?php

require_once __DIR__ . '/modele.php';

function proprietaireChatbot(): string
{
    $jeton = $_COOKIE['mvc2711_chat'] ?? '';
    if (!is_string($jeton) || !preg_match('/^[0-9a-f]{64}$/D', $jeton)) {
        $jeton = $_SESSION['jetonChatbot'] ?? bin2hex(random_bytes(32));
        $_SESSION['jetonChatbot'] = $jeton;
        setcookie('mvc2711_chat', $jeton, [
            'expires' => time() + 365 * 86400,
            'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/',
            'httponly' => true,
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
        ]);
    }
    return hash('sha256', $jeton);
}

function repondreChatbot(array $donnees, int $statut = 200): never
{
    http_response_code($statut);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$action = $_GET['action'] ?? 'lister';

switch ($action) {
    case 'chatbot':
        header('Cache-Control: no-store');
        $_SESSION['csrfChatbot'] ??= bin2hex(random_bytes(32));
        $proprietaire = proprietaireChatbot();
        $conversations = [];
        $conversation = null;
        $messages = [];
        $erreur = '';
        try {
            $pdo = preparerBaseChatbot();
            $conversations = listerConversations($pdo, $proprietaire);
            if (!isset($_GET['nouvelle'])) {
                $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (isset($_GET['id'])) {
                    $conversation = $id ? trouverConversation($pdo, $id, $proprietaire) : null;
                    if ($conversation === null) {
                        http_response_code(404);
                        $erreur = 'Cette conversation est introuvable.';
                    }
                } else {
                    $conversation = $conversations[0] ?? null;
                }
                if ($conversation !== null) {
                    $messages = historiqueConversation($pdo, (int) $conversation['id']);
                }
            }
        } catch (PDOException $e) {
            error_log('Chatbot MySQL - erreur ' . $e->getCode());
            http_response_code(503);
            $erreur = 'MySQL est inaccessible. Vérifiez que MySQL est démarré dans XAMPP sur le port 3307.';
        }

        require __DIR__ . '/chatbot.php';
        break;

    case 'envoyer_message':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Allow: POST');
            repondreChatbot(['success' => false, 'erreur' => 'Utilisez la méthode POST.'], 405);
        }
        $csrf = $_POST['csrf'] ?? null;
        if (!isset($_SESSION['csrfChatbot']) || !is_string($csrf) || !hash_equals($_SESSION['csrfChatbot'], $csrf)) {
            repondreChatbot(['success' => false, 'erreur' => 'Rechargez la page avant de réessayer.'], 403);
        }
        $question = $_POST['message'] ?? '';
        $question = is_string($question) ? trim($question) : '';
        if ($question === '' || !mb_check_encoding($question, 'UTF-8') || mb_strlen($question, 'UTF-8') > 4000) {
            repondreChatbot(['success' => false, 'erreur' => 'Saisissez une question de 1 à 4 000 caractères.'], 422);
        }
        $id = filter_var($_POST['conversation_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($id === false) {
            repondreChatbot(['success' => false, 'erreur' => 'Identifiant de conversation invalide.'], 422);
        }

        $pdo = null;
        try {
            require_once __DIR__ . '/IAService.php';
            $pdo = preparerBaseChatbot();
            $proprietaire = proprietaireChatbot();
            $conversation = $id ? trouverConversation($pdo, $id, $proprietaire) : null;
            if ($id && $conversation === null) {
                repondreChatbot(['success' => false, 'erreur' => 'Cette conversation est introuvable.'], 404);
            }

            $historique = $id ? historiqueConversation($pdo, $id, true) : [];
            set_time_limit(75);
            $reponse = demanderIA($question, $historique);
            // La question et sa réponse sont enregistrées ensemble après le succès de Gemini.
            $pdo->beginTransaction();
            if (!$id) {
                $id = creerConversation($pdo, $proprietaire, $question);
                $conversation = trouverConversation($pdo, $id, $proprietaire);
            }
            enregistrerMessage($pdo, $id, 'user', $question);
            enregistrerMessage($pdo, $id, 'assistant', $reponse);
            $pdo->commit();

            repondreChatbot(['success' => true, 'reponse' => $reponse, 'conversation' => $conversation]);
        } catch (PDOException $e) {
            if ($pdo && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('Chatbot MySQL - erreur ' . $e->getCode());
            repondreChatbot(['success' => false, 'erreur' => 'Impossible d’accéder aux conversations dans MySQL.'], 503);
        } catch (RuntimeException $e) {
            repondreChatbot(['success' => false, 'erreur' => $e->getMessage()], 502);
        }
        break;

    case 'ajouter':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ajouter($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['motdepasse']);
            $message = 'Utilisateur ajouté avec succès.';
        }
        require __DIR__ . '/ajouter.php';
        break;

    case 'modifier':
        $id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $u = $id ? rechercher($id) : false;
        if (!$u) {
            header('Location: index.php?action=lister');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            modifier($id, $_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['motdepasse']);
            header('Location: index.php?action=lister');
            exit;
        }
        require __DIR__ . '/modifier.php';
        break;

    case 'supprimer':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            supprimer($_POST['id']);
        }
        header('Location: index.php?action=lister');
        exit;

    case 'lister':
    default:
        $utilisateurs = lister();
        require __DIR__ . '/lister.php';
        break;
}
