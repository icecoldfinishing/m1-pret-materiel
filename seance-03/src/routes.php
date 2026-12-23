<?php
return [
    ['GET', '/', 'action_accueil'],
    ['GET', '/equipements', 'action_liste'],
    ['GET', '/equipements/{id}', 'action_detail'],
    ['GET', '/prets/nouveau', 'action_formulaire'],
    ['POST', '/prets/nouveau', 'action_enregistrer'],
    ['POST', '/prets/{id}/retour', 'action_retour'],

    ['GET', '/liste.php', 'action_redirection_liste'],
    ['GET', '/detail.php?id={id}', 'action_redirection_detail'],
];
