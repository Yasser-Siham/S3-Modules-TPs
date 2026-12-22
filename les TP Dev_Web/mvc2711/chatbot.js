const formulaire = document.querySelector('#chat-form');
const fil = document.querySelector('#conversation');
const erreur = document.querySelector('#erreur');
const attente = document.querySelector('#attente');

function allerAuDernierMessage() {
    fil.scrollTop = fil.scrollHeight;
}

function afficherMessage(role, texte) {
    const bulle = document.createElement('div');
    bulle.className = 'bubble ' + role;
    const auteur = document.createElement('strong');
    auteur.textContent = role === 'user' ? 'Vous' : 'Assistant IA';
    const contenu = document.createElement('p');
    contenu.dir = 'auto';
    contenu.textContent = texte;
    bulle.append(auteur, contenu);
    fil.append(bulle);
    allerAuDernierMessage();
    return bulle;
}

function afficherNouvelleConversation(conversation) {
    const lien = document.createElement('a');
    lien.href = 'index.php?action=chatbot&id=' + conversation.id;
    lien.textContent = conversation.titre;
    lien.setAttribute('aria-current', 'page');

    const element = document.createElement('li');
    element.append(lien);
    document.querySelector('#historique').prepend(element);
    document.querySelector('#historique-vide').hidden = true;
    document.querySelector('#titre-conversation').textContent = conversation.titre;
    history.replaceState(null, '', lien.href);
}

async function envoyerMessage(event) {
    event.preventDefault();
    const input = formulaire.elements.message;
    const bouton = formulaire.querySelector('button');
    const question = input.value.trim();
    if (bouton.disabled || !question) return;

    const donnees = new FormData(formulaire);
    donnees.set('message', question);
    const id = formulaire.elements.conversation_id;
    const bienvenue = document.querySelector('#bienvenue');
    if (bienvenue) bienvenue.hidden = true;
    const bulle = afficherMessage('user', question);
    erreur.hidden = true;
    attente.hidden = false;
    bouton.disabled = true;
    input.disabled = true;
    input.value = '';

    try {
        const response = await fetch(formulaire.action, { method: 'POST', body: donnees });
        const resultat = await response.json().catch(() => null);
        if (!response.ok || !resultat?.success) {
            throw new Error(resultat?.erreur || 'Le serveur est indisponible. Réessayez.');
        }
        if (id.value === '0') {
            id.value = resultat.conversation.id;
            afficherNouvelleConversation(resultat.conversation);
        }
        afficherMessage('assistant', resultat.reponse);
    } catch (e) {
        bulle.remove();
        if (bienvenue) bienvenue.hidden = fil.querySelector('.bubble') !== null;
        erreur.textContent = e instanceof TypeError ? 'Connexion interrompue. Réessayez.' : e.message;
        erreur.hidden = false;
        input.value = question;
    } finally {
        attente.hidden = true;
        bouton.disabled = false;
        input.disabled = false;
        input.focus();
    }
}

formulaire?.addEventListener('submit', envoyerMessage);
allerAuDernierMessage();
