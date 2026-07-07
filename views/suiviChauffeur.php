<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Suivi Chauffeur</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal">
    <h1>Tableau de Bord Chauffeur</h1>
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
        <div class="recapitulatifLabel">Tarif estimé</div>
        <div class="recapitulatifValeur"><?php echo number_format($course['prixEstime'], 2, ',', ' '); ?> €</div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Statut</div>
        <div class="recapitulatifValeur"><span class="badgeStatut"><?php echo htmlspecialchars($course['statut']); ?></span></div>
      </div>
    </div>
    <?php if ($course['statut'] === 'Chauffeur en route'): ?>
      <form action="index.php?action=demarrerCourse&id=<?php echo $course['id']; ?>" method="POST">
        <button type="submit" class="boutonAction">Démarrer la course</button>
      </form>
    <?php elseif ($course['statut'] === 'En cours'): ?>
      <form action="index.php?action=terminerCourse&id=<?php echo $course['id']; ?>" method="POST">
        <button type="submit" class="boutonAction">Terminer la course</button>
      </form>
    <?php endif; ?>
    <a href="index.php?action=suiviCourse&id=<?php echo $course['id']; ?>" class="boutonSecondaire">Voir la vue passager</a>
  </div>
</body>
</html>
