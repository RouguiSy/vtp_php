<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Commande Confirmée</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal" style="max-width: 700px;">
    <h1>Commande Confirmée</h1>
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
    <div class="notificationSimulee">
      <h3>Simulation de notifications</h3>
      <ul>
        <?php foreach ($course['chauffeursNotifies'] as $chauffeur): ?>
          <li>Notification envoyée à <?php echo htmlspecialchars($chauffeur); ?>...</li>
        <?php endforeach; ?>
      </ul>
    </div>
    <a href="index.php?action=saisirAdresses" class="boutonAction" style="text-align: center; text-decoration: none; display: block;">Commander une nouvelle course</a>
    <?php if (!empty($toutesLesCourses)): ?>
      <div class="historiqueSection">
        <h2>Historique des courses</h2>
        <table class="tableauCourses">
          <thead>
            <tr>
              <th>ID</th>
              <th>Départ</th>
              <th>Arrivée</th>
              <th>Tarif</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($toutesLesCourses as $uneCourse): ?>
              <tr>
                <td>#<?php echo htmlspecialchars($uneCourse['id']); ?></td>
                <td><?php echo htmlspecialchars($uneCourse['adresseDepart']); ?></td>
                <td><?php echo htmlspecialchars($uneCourse['adresseArrivee']); ?></td>
                <td><?php echo number_format($uneCourse['prixEstime'], 2, ',', ' '); ?> €</td>
                <td><span class="badgeStatut"><?php echo htmlspecialchars($uneCourse['statut']); ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
