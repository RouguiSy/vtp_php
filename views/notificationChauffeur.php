<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification Course Chauffeur</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal">
    <h1>Nouvelle Course Disponible</h1>
    <?php if (isset($erreur)): ?>
      <div class="messageErreur">
        <?php echo htmlspecialchars($erreur); ?>
      </div>
    <?php endif; ?>
    <div class="recapitulatif">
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
        <div class="recapitulatifLabel">Tarif</div>
        <div class="recapitulatifValeur"><?php echo number_format($course['prixEstime'], 2, ',', ' '); ?> €</div>
      </div>
    </div>
    <form action="index.php?action=accepterCourse&id=<?php echo $course['id']; ?>" method="POST">
      <button type="submit" class="boutonAction">Accepter la course</button>
    </form>
    <a href="index.php?action=saisirAdresses" class="boutonSecondaire">Retour au client</a>
  </div>
</body>
</html>
