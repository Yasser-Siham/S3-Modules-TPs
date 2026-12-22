<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assistant IA</title>
    <link rel="stylesheet" href="stylechatbot.css">
    <script src="chatbot.js" defer></script>
</head>
<body>
    <header class="topbar">
        <a href="index.php?action=lister">← Accueil</a>
        <h1>Assistant IA</h1>
    </header>
    <main class="chat">
        <aside class="history" aria-labelledby="titre-historique">
            <a class="new-chat" href="index.php?action=chatbot&amp;nouvelle=1">+ Nouvelle conversation</a>
            <h2 id="titre-historique">Historique</h2>
            <p id="historique-vide"<?= $conversations ? ' hidden' : '' ?>>Aucune conversation enregistrée.</p>
            <ul id="historique">
                <?php foreach ($conversations as $element): ?>
                    <li>
                        <a href="index.php?action=chatbot&amp;id=<?= (int) $element['id'] ?>"
                            <?= (int) ($conversation['id'] ?? 0) === (int) $element['id'] ? 'aria-current="page"' : '' ?>>
                            <?= htmlspecialchars($element['titre'] ?: 'Conversation', ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <section class="panel" aria-labelledby="titre-conversation">
            <h2 id="titre-conversation"><?= htmlspecialchars($conversation['titre'] ?? 'Nouvelle conversation', ENT_QUOTES, 'UTF-8') ?></h2>
            <div id="conversation" role="log" aria-labelledby="titre-conversation" tabindex="0">
                <?php if ($messages === [] && $erreur === ''): ?>
                    <p id="bienvenue" class="welcome">Bonjour ! Quel sujet souhaitez-vous aborder ?</p>
                <?php endif; ?>
                <?php foreach ($messages as $message): ?>
                    <div class="bubble <?= $message['role'] === 'user' ? 'user' : 'assistant' ?>">
                        <strong><?= $message['role'] === 'user' ? 'Vous' : 'Assistant IA' ?></strong>
                        <p dir="auto"><?= htmlspecialchars($message['contenu'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <p id="erreur" role="alert"<?= $erreur === '' ? ' hidden' : '' ?>><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
            <p id="attente" role="status" hidden>Gemini prépare sa réponse…</p>
            <?php if ($erreur === ''): ?>
                <form id="chat-form" action="index.php?action=envoyer_message" method="post">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrfChatbot'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="conversation_id" value="<?= (int) ($conversation['id'] ?? 0) ?>">
                    <input id="message" name="message" type="text" dir="auto" aria-label="Votre question"
                        placeholder="Écrivez votre question…" maxlength="4000" required>
                    <button type="submit">Envoyer</button>
                </form>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
