<?php
require_once 'includes/fonctions.php';

$query      = trim($_GET['q'] ?? '');
$recherche  = $query !== '';
$colis      = rechercherColis($query);
$nbResultat = count($colis);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Bestie — Recherche</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
  <a href="index.php" class="logo">My <span>Bestie</span></a>
  <nav class="header-nav">
    <a href="index.php"   class="btn btn-secondary">← Liste complète</a>
    <a href="ajouter.php" class="btn btn-primary">+ Nouveau colis</a>
  </nav>
</header>

<main>
  <h1 class="page-title"><em>Recherche</em></h1>
  <p class="subtitle">Par numéro de suivi ou numéro de téléphone</p>

  <form method="GET" action="recherche.php" class="search-bar">
    <input type="text" name="q" class="search-input"
      placeholder="Numéro de suivi ou téléphone…"
      value="<?= h($query) ?>" autocomplete="off" autofocus>
    <button type="submit" class="btn btn-secondary">Rechercher</button>
    <?php if ($recherche): ?>
      <a href="recherche.php" class="btn btn-ghost">✕ Effacer</a>
    <?php endif; ?>
  </form>

  <?php if ($recherche): ?>
    <div class="stats">
      <span>
        <strong><?= $nbResultat ?></strong> résultat<?= $nbResultat > 1 ? 's' : '' ?>
        pour « <em style="color:var(--accent2)"><?= h($query) ?></em> »
      </span>
    </div>
  <?php endif; ?>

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
        <?php if (!$recherche): ?>
          <tr>
            <td colspan="5">
              <div class="empty">
                <div class="empty-icon">🔍</div>
                <p>Entrez un numéro de suivi ou un téléphone pour lancer la recherche.</p>
              </div>
            </td>
          </tr>
        <?php elseif (empty($colis)): ?>
          <tr>
            <td colspan="5">
              <div class="empty">
                <div class="empty-icon">📭</div>
                <p>Aucun colis trouvé pour « <?= h($query) ?> ».</p>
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