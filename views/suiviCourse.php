<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Suivi de votre Course</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal">
    <h1>Suivi de la Course</h1>
    <div class="notificationSimulee">
      <h3>Chauffeur en route</h3>
      <ul>
        <li>Chauffeur : <?php echo htmlspecialchars($course['chauffeur']['nom']); ?></li>
        <li>Téléphone : <?php echo htmlspecialchars($course['chauffeur']['telephone']); ?></li>
        <li>Véhicule : <?php echo htmlspecialchars($course['chauffeur']['vehicule']); ?></li>
      </ul>
    </div>
    <div class="recapitulatif">
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Course #</div>
        <div class="recapitulatifValeur"><?php echo htmlspecialchars($course['id']); ?></div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Départ</div>
        <div class="recapitulatifValeur"><?php echo htmlspecialchars($course['adresseDepart']); ?></div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Arrivée</div>
        <div class="recapitulatifValeur"><?php echo htmlspecialchars($course['adresseArrivee']); ?></div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Distance</div>
        <div class="recapitulatifValeur"><?php echo number_format($course['distance'], 1, ',', ' '); ?> km</div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Prix</div>
        <div class="recapitulatifValeur"><?php echo number_format($course['prixEstime'], 2, ',', ' '); ?> €</div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Statut</div>
        <div class="recapitulatifValeur"><span class="badgeStatut"><?php echo htmlspecialchars($course['statut']); ?></span></div>
      </div>
    </div>
    <a href="index.php?action=saisirAdresses" class="boutonAction" style="text-align: center; text-decoration: none; display: block;">Retour à l'accueil</a>
  </div>
</body>
</html>
