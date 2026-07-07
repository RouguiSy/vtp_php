<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Estimation de la Course</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal">
    <h1>Estimation de votre Course</h1>
    <div class="recapitulatif">
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Départ</div>
        <div class="recapitulatifValeur"><?php echo htmlspecialchars($adresseDepart); ?></div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Arrivée</div>
        <div class="recapitulatifValeur"><?php echo htmlspecialchars($adresseArrivee); ?></div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Distance estimée</div>
        <div class="recapitulatifValeur"><?php echo number_format($distance, 1, ',', ' '); ?> km</div>
      </div>
      <div class="recapitulatifLigne">
        <div class="recapitulatifLabel">Tarif estimé</div>
        <div class="recapitulatifValeur"><?php echo number_format($prixEstime, 2, ',', ' '); ?> €</div>
      </div>
    </div>
    <form action="index.php?action=validerCommande" method="POST">
      <button type="submit" class="boutonAction">Valider la commande</button>
    </form>
    <a href="index.php?action=saisirAdresses" class="boutonSecondaire">Modifier les adresses</a>
  </div>
</body>
</html>
