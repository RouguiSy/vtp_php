<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Commander une Course</title>
  <link rel="stylesheet" href="views/style.css">
</head>
<body>
  <div class="conteneurPrincipal">
    <h1>Commander une Course</h1>
    <?php if (isset($erreur)): ?>
      <div class="messageErreur">
        <?php echo htmlspecialchars($erreur); ?>
      </div>
    <?php endif; ?>
    <form action="index.php?action=calculerEstimation" method="POST">
      <div class="formulaireGroupe">
        <label for="adresseDepart">Adresse de départ</label>
        <input type="text" id="adresseDepart" name="adresseDepart" required placeholder="Ex: 10 Rue de la Paix, Paris" value="<?php echo htmlspecialchars($adresseDepart ?? ''); ?>">
      </div>
      <div class="formulaireGroupe">
        <label for="adresseArrivee">Adresse d'arrivée</label>
        <input type="text" id="adresseArrivee" name="adresseArrivee" required placeholder="Ex: 20 Avenue des Champs-Élysées, Paris" value="<?php echo htmlspecialchars($adresseArrivee ?? ''); ?>">
      </div>
      <button type="submit" class="boutonAction">Calculer l'estimation</button>
    </form>
  </div>
</body>
</html>
