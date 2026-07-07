<?php

class CourseControleur {
    public function saisirAdresses($erreur = null, $adresseDepart = '', $adresseArrivee = '') {
        require_once __DIR__ . '/../views/saisieAdresses.php';
    }

    public function calculerEstimation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $adresseDepart = trim($_POST['adresseDepart'] ?? '');
        $adresseArrivee = trim($_POST['adresseArrivee'] ?? '');

        if (empty($adresseDepart) || empty($adresseArrivee)) {
            $this->saisirAdresses('Veuillez saisir les deux adresses.', $adresseDepart, $adresseArrivee);
            return;
        }

        require_once __DIR__ . '/../services/calculService.php';

        $distance = CalculService::calculerDistance($adresseDepart, $adresseArrivee);
        $prixEstime = CalculService::calculerPrixEstime($distance);

        $_SESSION['commandeEnCours'] = [
            'adresseDepart' => $adresseDepart,
            'adresseArrivee' => $adresseArrivee,
            'distance' => $distance,
            'prixEstime' => $prixEstime
        ];

        require_once __DIR__ . '/../views/estimation.php';
    }
}
