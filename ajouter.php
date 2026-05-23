<?php
require_once 'includes/fonctions.php';

$errors = [];
$vals   = ['numero' => '', 'client' => '', 'telephone' => '', 'description' => '', 'statut' => 'En attente'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vals = [
        'numero'      => trim($_POST['numero']      ?? ''),
        'client'      => trim($_POST['client']      ?? ''),
        'telephone'   => trim($_POST['telephone']   ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'statut'      => trim($_POST['statut']      ?? ''),
    ];

    if ($vals['numero'] === '')
        $errors['numero'] = 'Le numéro de suivi est requis.';
    elseif (numeroExiste($vals['numero']))
        $errors['numero'] = 'Ce numéro de suivi existe déjà.';

    if ($vals['client'] === '')
        $errors['client'] = 'Le nom du client est requis.';

    if ($vals['telephone'] === '')
        $errors['telephone'] = 'Le téléphone est requis.';
    elseif (!preg_match('/^[0-9\s\+\-\.]{6,20}$/', $vals['telephone']))
        $errors['telephone'] = 'Format de téléphone invalide.';

    if ($vals['description'] === '')
        $errors['description'] = 'La description est requise.';

    if (!in_array($vals['statut'], ['En attente', 'En cours', 'Livré']))
        $errors['statut'] = 'Veuillez sélectionner un statut.';

    if (empty($errors)) {
        $nouveau = [
            'numero'      => strtoupper($vals['numero']),
            'client'      => $vals['client'],
            'telephone'   => $vals['telephone'],
            'description' => $vals['description'],
            'statut'      => $vals['statut'],
        ];
        if (ajouterColis($nouveau)) {
            header('Location: index.php?success=1');
            exit;
        }
        $errors['global'] = 'Erreur lors de l\'enregistrement.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Bestie — Ajouter un colis</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
  <a href="index.php" class="logo">My <span>Bestie</span></a>
  <nav class="header-nav">
    <a href="index.php" class="back-link">← Retour à la liste</a>
  </nav>
</header>

<main class="main-narrow">
  <h1 class="page-title">Nouveau <em>colis</em></h1>
  <p class="subtitle">Remplissez le formulaire pour enregistrer un envoi</p>

  <?php if (!empty($errors['global'])): ?>
    <div class="flash flash-error">⚠ <?= h($errors['global']) ?></div>
  <?php elseif (!empty($errors)): ?>
    <div class="flash flash-error">⚠ Veuillez corriger les <?= count($errors) ?> erreur(s) ci-dessous.</div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" action="ajouter.php" novalidate>

      <div class="form-group">
        <label class="form-label" for="numero">Numéro de suivi <span class="req">*</span></label>
        <input type="text" id="numero" name="numero"
          class="form-control <?= isset($errors['numero']) ? 'is-error' : '' ?>"
          value="<?= h($vals['numero']) ?>" placeholder="ex. TRK-123456" autocomplete="off">
        <?php if (isset($errors['numero'])): ?>
          <p class="form-error">✕ <?= h($errors['numero']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="client">Nom du client <span class="req">*</span></label>
        <input type="text" id="client" name="client"
          class="form-control <?= isset($errors['client']) ? 'is-error' : '' ?>"
          value="<?= h($vals['client']) ?>" placeholder="Prénom et nom">
        <?php if (isset($errors['client'])): ?>
          <p class="form-error">✕ <?= h($errors['client']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="telephone">Téléphone <span class="req">*</span></label>
        <input type="tel" id="telephone" name="telephone"
          class="form-control <?= isset($errors['telephone']) ? 'is-error' : '' ?>"
          value="<?= h($vals['telephone']) ?>" placeholder="ex. 0612345678">
        <?php if (isset($errors['telephone'])): ?>
          <p class="form-error">✕ <?= h($errors['telephone']) ?></p>
        <?php endif; ?>
      </div>

      <div class="form-group">
        <label class="form-label" for="description">Description <span class="req">*</span></label>
        <textarea id="description" name="description"
          class="form-control <?= isset($errors['description']) ? 'is-error' : '' ?>"
          placeholder="Contenu, fragile, dimensions…"><?= h($vals['description']) ?></textarea>
        <?php if (isset($errors['description'])): ?>
          <p class="form-error">✕ <?= h($errors['description']) ?></p>
        <?php endif; ?>
      </div>

      <hr class="divider">

      <div class="form-group">
        <label class="form-label">Statut <span class="req">*</span></label>
        <div class="radio-group">
          <?php foreach (['En attente', 'En cours', 'Livré'] as $s): ?>
            <div class="radio-item">
              <input type="radio" id="statut_<?= $s ?>" name="statut" value="<?= $s ?>"
                <?= $vals['statut'] === $s ? 'checked' : '' ?>>
              <label class="radio-label" for="statut_<?= $s ?>"><?= $s ?></label>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (isset($errors['statut'])): ?>
          <p class="form-error">✕ <?= h($errors['statut']) ?></p>
        <?php endif; ?>
      </div>

      <hr class="divider">

      <button type="submit" class="btn-submit">Enregistrer le colis →</button>

    </form>
  </div>
</main>

<footer>
  My Bestie &copy; <?= date('Y') ?> — Application de suivi de colis
</footer>

</body>
</html>