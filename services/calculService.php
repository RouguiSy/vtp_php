<?php

class CalculService {
    public static function calculerDistance($adresseDepart, $adresseArrivee) {
        $longueur = strlen($adresseDepart) + strlen($adresseArrivee);
        return ($longueur % 25) + 3;
    }

    public static function calculerPrixEstime($distance) {
        return $distance * 1.8 + 2.5;
    }
}
