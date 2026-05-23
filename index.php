<?php
require_once 'includes/fonctions.php';

$success = isset($_GET['success']) && $_GET['success'] === '1';
$colis   = getColis();
$total   = count($colis);
$attente = count(array_filter($colis, fn($c) => $c['statut'] === 'En attente'));
$encours = count(array_filter($colis, fn($c) => $c['statut'] === 'En cours'));
$livre   = count(array_filter($colis, fn($c) => $c['statut'] === 'Livré'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Bestie — Liste des colis</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
  <a href="index.php" class="logo">My <span>Bestie</span></a>
  <nav class="header-nav">
    <a href="recherche.php" class="btn btn-secondary">Rechercher</a>
    <a href="ajouter.php"   class="btn btn-primary">+ Nouveau colis</a>
  </nav>
</header>

<main>
  <h1 class="page-title">Liste des <em>colis</em></h1>
  <p class="subtitle">Tous les envois enregistrés dans le système</p>

  <?php if ($success): ?>
    <div class="flash flash-success">✓ Colis ajouté avec succès.</div>
  <?php endif; ?>

  <div class="stats">
    <span><strong><?= $total ?></strong> colis au total</span>
    <span><strong style="color:var(--attente)"><?= $attente ?></strong> en attente</span>
    <span><strong style="color:var(--encours)"><?= $encours ?></strong> en cours</span>
    <span><strong style="color:var(--livre)"><?= $livre ?></strong> livrés</span>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>N° Suivi</th>
          <th>Client</th>
          <th>Téléphone</th>
          <th>Description</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($colis)): ?>
          <tr>
            <td colspan="5">
              <div class="empty">
                <div class="empty-icon">📦</div>
                <p>Aucun colis enregistré. <a href="ajouter.php" style="color:var(--accent2)">Ajouter le premier</a>.</p>
              </div>
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($colis as $c): ?>
            <tr>
              <td class="td-numero"><?= h($c['numero']) ?></td>
              <td class="td-client"><?= h($c['client']) ?></td>
              <td class="td-phone"><?= h($c['telephone']) ?></td>
              <td class="td-desc" title="<?= h($c['description']) ?>"><?= h($c['description']) ?></td>
              <td><span class="badge <?= classeStatut($c['statut']) ?>"><?= h($c['statut']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>

<footer>
  My Bestie &copy; <?= date('Y') ?> — Application de suivi de colis
</footer>

</body>
</html>