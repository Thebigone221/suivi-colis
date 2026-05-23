<?php

function getColis() {
    $fichier = __DIR__ . '/../data/colis.json';
    if (!file_exists($fichier)) return [];
    $colis = json_decode(file_get_contents($fichier), true);
    return is_array($colis) ? $colis : [];
}

function sauvegarderColis($colis) {
    $fichier = __DIR__ . '/../data/colis.json';
    $dossier = dirname($fichier);
    if (!is_dir($dossier)) mkdir($dossier, 0755, true);
    return file_put_contents($fichier, json_encode($colis, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function numeroExiste($numero) {
    foreach (getColis() as $c) {
        if (strtolower($c['numero']) === strtolower(trim($numero))) return true;
    }
    return false;
}

function ajouterColis($donnees) {
    $colis = getColis();
    $colis[] = $donnees;
    return sauvegarderColis($colis);
}

function rechercherColis($query) {
    $query = trim($query);
    if ($query === '') return getColis();
    return array_values(array_filter(getColis(), function($c) use ($query) {
        return stripos($c['numero'], $query) !== false
            || stripos($c['telephone'], $query) !== false;
    }));
}

function classeStatut($statut) {
    return match($statut) {
        'En attente' => 'badge-attente',
        'En cours'   => 'badge-encours',
        'Livré'      => 'badge-livre',
        default      => 'badge-attente'
    };
}

function h($valeur) {
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}