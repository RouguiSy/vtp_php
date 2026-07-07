<?php

class VerificationService {
    public static function verifierDisponibiliteCourse($courseId) {
        if (!isset($_SESSION['courses'][$courseId])) {
            return false;
        }

        $course = $_SESSION['courses'][$courseId];
        return ($course['statut'] ?? '') === 'En recherche';
    }
}
