<?php

require_once __DIR__ . '/api.php';

function demanderIA(string $question, array $historique = []): string
{
    if (GEMINI_API_KEY === '') {
        throw new RuntimeException("Configurez la clé Gemini sur le serveur pour envoyer un message.");
    }
    if (preg_match('/[\r\n]/', GEMINI_API_KEY)) {
        throw new RuntimeException("Vérifiez le format de la clé Gemini configurée sur le serveur.");
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException("L'extension cURL de PHP doit être activée.");
    }

    $messages = [];
    foreach ($historique as $message) {
        $messages[] = [
            'role' => $message['role'] === 'assistant' ? 'model' : 'user',
            'parts' => [['text' => $message['contenu']]],
        ];
    }
    $messages[] = ['role' => 'user', 'parts' => [['text' => $question]]];

    $donnees = [
        'systemInstruction' => [
            'parts' => [['text' => 'Tu es un assistant utile et pédagogique. Réponds en français.']],
        ],
        'contents' => $messages,
        'generationConfig' => ['maxOutputTokens' => 4096],
    ];

    try {
        return appelerGemini(GEMINI_MODEL, $donnees, 16);
    } catch (RuntimeException $e) {
        if (!in_array($e->getCode(), [28, 500, 502, 503, 504], true)) {
            throw $e;
        }
        // Gemini Flash-Lite prend le relais si le modèle demandé est indisponible.
        return appelerGemini('gemini-3.5-flash-lite', $donnees, 16);
    }
}

function appelerGemini(string $modele, array $donnees, int $delai): string
{
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/' . $modele . ':generateContent';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-goog-api-key: ' . GEMINI_API_KEY,
        ],
        CURLOPT_POSTFIELDS => json_encode($donnees, JSON_THROW_ON_ERROR),
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT => $delai,
    ]);
    $certificatsXampp = dirname(__DIR__, 2) . '/apache/bin/curl-ca-bundle.crt';
    if (!ini_get('curl.cainfo') && is_file($certificatsXampp)) {
        curl_setopt($ch, CURLOPT_CAINFO, $certificatsXampp);
    }
    $resultat = curl_exec($ch);
    $statut = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $erreur = curl_errno($ch);
    $connexion = curl_getinfo($ch, CURLINFO_CONNECT_TIME);
    curl_close($ch);

    if ($resultat === false) {
        error_log("Chatbot Gemini - erreur cURL $erreur, connexion après {$connexion}s");
        if ($erreur === CURLE_OPERATION_TIMEDOUT) {
            throw new RuntimeException('Gemini ne répond pas dans le délai prévu. Réessayez dans un instant.', CURLE_OPERATION_TIMEDOUT);
        }
        throw new RuntimeException('Connexion à Gemini indisponible. Réessayez dans un instant.');
    }

    $donnees = json_decode($resultat, true);
    if ($statut < 200 || $statut >= 300) {
        $etat = $donnees['error']['status'] ?? '';
        $etat = is_string($etat) && preg_match('/^[A-Z_]+$/D', $etat) ? " ($etat)" : '';
        error_log("Chatbot Gemini - réponse HTTP $statut$etat");
        throw new RuntimeException(match ($statut) {
            400, 401, 403 => "Gemini a refusé la requête (HTTP $statut). Vérifiez la clé et les autorisations du projet.",
            404 => 'Le modèle ' . $modele . " est indisponible pour cette clé Gemini.",
            429 => "La limite de requêtes ou le quota Gemini est atteint. Réessayez plus tard.",
            default => "Gemini est momentanément indisponible (HTTP $statut).",
        }, $statut);
    }

    $textes = [];
    foreach ($donnees['candidates'][0]['content']['parts'] ?? [] as $partie) {
        if (empty($partie['thought']) && isset($partie['text']) && is_string($partie['text'])) {
            $textes[] = $partie['text'];
        }
    }
    $reponse = trim(implode('', $textes));
    if ($reponse === '') {
        throw new RuntimeException("Gemini n’a renvoyé aucun texte. Reformulez votre question.");
    }
    return $reponse;
}


