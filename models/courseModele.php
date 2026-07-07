<?php

class CourseModele {
    public function enregistrerCourse($adresseDepart, $adresseArrivee, $distance, $prixEstime) {
        $courseId = count($_SESSION['courses']) + 1;

        $chauffeursProches = ['Jean-Marc', 'Sophie', 'Mamadou'];
        $notifications = [];
        foreach ($chauffeursProches as $chauffeur) {
            $notifications[] = $chauffeur;
        }

        $course = [
            'id' => $courseId,
            'adresseDepart' => $adresseDepart,
            'adresseArrivee' => $adresseArrivee,
            'distance' => $distance,
            'prixEstime' => $prixEstime,
            'statut' => 'En recherche',
            'chauffeursNotifies' => $notifications
        ];

        $_SESSION['courses'][$courseId] = $course;

        return $courseId;
    }

    public function affecterChauffeur($courseId, $chauffeurNom, $chauffeurTelephone, $vehiculeDetails) {
        if (!isset($_SESSION['courses'][$courseId])) {
            return false;
        }

        $_SESSION['courses'][$courseId]['statut'] = 'Chauffeur en route';
        $_SESSION['courses'][$courseId]['chauffeur'] = [
            'nom' => $chauffeurNom,
            'telephone' => $chauffeurTelephone,
            'vehicule' => $vehiculeDetails
        ];

        return true;
    }

    public function demarrerCourse($courseId) {
        if (!isset($_SESSION['courses'][$courseId])) {
            return false;
        }

        $_SESSION['courses'][$courseId]['statut'] = 'En cours';

        return true;
    }
}
