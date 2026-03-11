<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'nom_projet' => trim($_GET['nom_projet'] ?? 'Back-office'),
    'client' => trim($_GET['client'] ?? 'thales'),
    'description' => trim($_GET['description'] ?? 'Projet interne pour gérer les tickets et la facturation.'),
    'statut_projet' => trim($_GET['statut_projet'] ?? 'actif'),
    'type_contrat' => trim($_GET['type_contrat'] ?? 'forfait_heures'),
    'heures_incluses' => trim($_GET['heures_incluses'] ?? '50'),
    'taux_horaire' => trim($_GET['taux_horaire'] ?? '80'),
    'auto_facturable' => trim($_GET['auto_facturable'] ?? 'auto')
];

$clientLabels = [
    'thales' => 'Thales',
    'roger' => 'Roger',
    'dji' => 'DJI'
];

$statutLabels = [
    'actif' => 'Actif',
    'pause' => 'En pause',
    'termine' => 'Terminé',
    'archive' => 'Archivé'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? $value);
    }

    $heures = (float) ($values['heures_incluses'] === '' ? '0' : $values['heures_incluses']);
    $consomme = 22;
    $restant = max($heures - $consomme, 0);
    $progression = $heures > 0 ? min(round(($consomme / $heures) * 100), 100) : 0;

    header('Location: Detail_projet.php?' . http_build_query([
        'project_updated' => 1,
        'nom_projet' => $values['nom_projet'],
        'client' => $clientLabels[$values['client']] ?? 'Thales',
        'statut_projet' => $statutLabels[$values['statut_projet']] ?? 'Actif',
        'heures_incluses' => $values['heures_incluses'] === '' ? '0' : $values['heures_incluses'],
        'consomme' => $consomme,
        'restant' => $restant,
        'progression' => $progression,
        'collabs' => ['Ingénieur Team', 'Support Team']
    ]));
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Éditer un projet — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
  <script src="edition.js" defer></script>
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Éditer un projet</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php">Tableau de bord</a>
        <a href="Liste_des_projets.php">Projets</a>
        <a href="Creation_projet.php">Créer un projet</a>
        <a href="Detail_projet.php">Détail projet</a>
        <a href="Edition_projet.php" aria-current="page">Éditer projet</a>
        <a href="Liste_des_tickets.php">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <nav class="breadcrumb" aria-label="Fil d'Ariane">
        <a class="back-link" href="Detail_projet.php">← Retour au projet</a>
        <span class="sep">/</span>
        <span class="breadcrumb-current">Édition</span>
      </nav>

      <section class="card">
        <h2 class="card-title">Modifier “<?= e($values['nom_projet']) ?>”</h2>
        <div id="formMessage" class="form-message" aria-live="polite"></div>
      </section>

      <section class="card">
        <form action="Edition_projet.php" method="post" novalidate>
          <fieldset class="form_block">
            <legend class="form_legend">Informations du projet</legend>

            <div class="form_grid">
              <div class="field">
                <label for="nom_projet">Nom du projet</label>
                <input id="nom_projet" name="nom_projet" type="text" value="<?= e($values['nom_projet']) ?>">
                <p class="field-error" id="error-nom_projet"></p>
              </div>

              <div class="field">
                <label for="client">Client</label>
                <select id="client" name="client" required>
                  <option value="thales" <?= $values['client'] === 'thales' ? 'selected' : '' ?>>Thales</option>
                  <option value="roger" <?= $values['client'] === 'roger' ? 'selected' : '' ?>>Roger</option>
                  <option value="dji" <?= $values['client'] === 'dji' ? 'selected' : '' ?>>DJI</option>
                </select>
                <p class="field-error" id="error-client"></p>
              </div>

              <div class="field form_grid_full">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= e($values['description']) ?></textarea>
              </div>

              <div class="field">
                <label for="statut_projet">Statut</label>
                <select id="statut_projet" name="statut_projet">
                  <option value="actif" <?= $values['statut_projet'] === 'actif' ? 'selected' : '' ?>>Actif</option>
                  <option value="pause" <?= $values['statut_projet'] === 'pause' ? 'selected' : '' ?>>En pause</option>
                  <option value="termine" <?= $values['statut_projet'] === 'termine' ? 'selected' : '' ?>>Terminé</option>
                  <option value="archive" <?= $values['statut_projet'] === 'archive' ? 'selected' : '' ?>>Archivé</option>
                </select>
              </div>

              <div class="field">
                <label for="type_contrat">Type de contrat</label>
                <select id="type_contrat" name="type_contrat">
                  <option value="forfait_heures" <?= $values['type_contrat'] === 'forfait_heures' ? 'selected' : '' ?>>Forfait (enveloppe d'heures)</option>
                  <option value="regie" <?= $values['type_contrat'] === 'regie' ? 'selected' : '' ?>>Régie (facturation au temps)</option>
                </select>
              </div>
            </div>
          </fieldset>

          <fieldset class="form_block">
            <legend class="form_legend">Contrat</legend>

            <div class="form_grid">

              <div class="field contract-hours">
                <label for="heures_incluses">Heures incluses</label>
                <input id="heures_incluses" name="heures_incluses" type="number" value="<?= e($values['heures_incluses']) ?>" min="0" step="1">
                <p class="field-error" id="error-heures"></p>
              </div>

              <div class="field">
                <label for="taux_horaire">Taux horaire (supp.)</label>
                <input id="taux_horaire" name="taux_horaire" type="number" value="<?= e($values['taux_horaire']) ?>" min="0" step="0.5">
                <p class="field-error" id="error-taux"></p>
              </div>

              <div class="field form_grid_full">
                <label for="auto_facturable">Quand les heures sont épuisées…</label>
                <select id="auto_facturable" name="auto_facturable">
                  <option value="auto" <?= $values['auto_facturable'] === 'auto' ? 'selected' : '' ?>>Marquer automatiquement “facturable”</option>
                  <option value="manuel" <?= $values['auto_facturable'] === 'manuel' ? 'selected' : '' ?>>Laisser le choix au collaborateur</option>
                </select>
              </div>
            </div>
          </fieldset>

          <div class="form_actions">
            <button class="btn_primary" type="submit">Enregistrer</button>
            <a class="btn_link" href="Detail_projet.php">Annuler</a>
          </div>
        </form>
      </section>
    </main>
  </div>
</body>
</html>
