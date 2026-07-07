<?php

session_start();

if (!isset($_SESSION['courses'])) {
    $_SESSION['courses'] = [];
}

require_once __DIR__ . '/controllers/courseControleur.php';

$action = $_GET['action'] ?? 'saisirAdresses';

$controleur = new CourseControleur();

if ($action === 'saisirAdresses') {
    $controleur->saisirAdresses();
} elseif ($action === 'calculerEstimation') {
    $controleur->calculerEstimation();
} elseif ($action === 'validerCommande') {
    $controleur->validerCommande();
} elseif ($action === 'confirmerCommande') {
    $controleur->confirmerCommande();
} elseif ($action === 'notificationChauffeur') {
    $controleur->notificationChauffeur();
} elseif ($action === 'accepterCourse') {
    $controleur->accepterCourse();
} elseif ($action === 'suiviCourse') {
    $controleur->suiviCourse();
} elseif ($action === 'suiviChauffeur') {
    $controleur->suiviChauffeur();
} elseif ($action === 'demarrerCourse') {
    $controleur->demarrerCourse();
} elseif ($action === 'terminerCourse') {
    $controleur->terminerCourse();
} else {
    header('Location: index.php?action=saisirAdresses');
    exit;
}
