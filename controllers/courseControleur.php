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

    public function validerCommande() {
        if (!isset($_SESSION['commandeEnCours'])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $commande = $_SESSION['commandeEnCours'];
        $adresseDepart = trim($commande['adresseDepart'] ?? '');
        $adresseArrivee = trim($commande['adresseArrivee'] ?? '');
        $distance = $commande['distance'] ?? 0;
        $prixEstime = $commande['prixEstime'] ?? 0;

        if (empty($adresseDepart) || empty($adresseArrivee) || $distance <= 0 || $prixEstime <= 0) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        require_once __DIR__ . '/../models/courseModele.php';
        $modele = new CourseModele();
        $courseId = $modele->enregistrerCourse($adresseDepart, $adresseArrivee, $distance, $prixEstime);

        unset($_SESSION['commandeEnCours']);
        $_SESSION['derniereCourseId'] = $courseId;

        header('Location: index.php?action=confirmerCommande');
        exit;
    }

    public function confirmerCommande() {
        $courseId = $_SESSION['derniereCourseId'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];
        $toutesLesCourses = $_SESSION['courses'];

        require_once __DIR__ . '/../views/confirmation.php';
    }

    public function notificationChauffeur() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];

        require_once __DIR__ . '/../views/notificationChauffeur.php';
    }

    public function accepterCourse() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        require_once __DIR__ . '/../services/verificationService.php';

        if (!VerificationService::verifierDisponibiliteCourse($courseId)) {
            $course = $_SESSION['courses'][$courseId];
            $erreur = 'La course n\'est plus disponible.';
            require_once __DIR__ . '/../views/notificationChauffeur.php';
            return;
        }

        require_once __DIR__ . '/../models/courseModele.php';
        $modele = new CourseModele();
        $modele->affecterChauffeur($courseId, 'Jean-Marc', '+33 6 12 34 56 78', 'Tesla Model 3 Noire (AB-123-CD)');

        header('Location: index.php?action=suiviCourse&id=' . $courseId);
        exit;
    }

    public function suiviCourse() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];

        require_once __DIR__ . '/../views/suiviCourse.php';
    }

    public function suiviChauffeur() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];

        require_once __DIR__ . '/../views/suiviChauffeur.php';
    }

    public function demarrerCourse() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];

        if ($course['statut'] !== 'Chauffeur en route') {
            header('Location: index.php?action=suiviChauffeur&id=' . $courseId);
            exit;
        }

        require_once __DIR__ . '/../models/courseModele.php';
        $modele = new CourseModele();
        $modele->demarrerCourse($courseId);

        header('Location: index.php?action=suiviChauffeur&id=' . $courseId);
        exit;
    }

    public function terminerCourse() {
        $courseId = $_GET['id'] ?? null;

        if (!$courseId || !isset($_SESSION['courses'][$courseId])) {
            header('Location: index.php?action=saisirAdresses');
            exit;
        }

        $course = $_SESSION['courses'][$courseId];

        if ($course['statut'] !== 'En cours') {
            header('Location: index.php?action=suiviChauffeur&id=' . $courseId);
            exit;
        }

        $_SESSION['courses'][$courseId]['statut'] = 'Fin signalée';

        header('Location: index.php?action=suiviChauffeur&id=' . $courseId);
        exit;
    }
}
