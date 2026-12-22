<?php

$cleGemini = trim((string) getenv('GEMINI_API_KEY'));
$fichierCle = __DIR__ . '/.chatbot-private/gemini-key.php';
if ($cleGemini === '' && is_file($fichierCle)) {
    $cleGemini = trim((string) (require $fichierCle));
}

define('GEMINI_API_KEY', $cleGemini);
define('GEMINI_MODEL', 'gemini-3.8-flash');
