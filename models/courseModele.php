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
}
