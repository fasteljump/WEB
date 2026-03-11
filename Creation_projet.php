<?php
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$values = [
    'nom_projet' => '',
    'client' => '',
    'description' => '',
    'date_debut' => '',
    'date_fin' => '',
    'statut_projet' => 'actif',
    'type_contrat' => 'forfait_heures',
    'heures_incluses' => '',
    'taux_horaire' => '',
    'validite_debut' => '',
    'validite_fin' => '',
    'auto_facturable' => 'auto',
    'collabs' => []
];

$clients = [
    'thales' => 'Thales',
    'roger' => 'Roger',
    'dji' => 'DJI'
];

$statuts = [
    'actif' => 'Actif',
    'pause' => 'En pause',
    'termine' => 'Terminé',
    'archive' => 'Archivé'
];

$collabsLabels = [
    'alex' => 'Alex (dev)',
    'sam' => 'Sam (support)',
    'chloe' => 'Chloé (design)',
    'mohamed' => 'Mohamed (dev)'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        if ($key === 'collabs') {
            $values[$key] = $_POST[$key] ?? [];
        } else {
            $values[$key] = trim($_POST[$key] ?? $value);
        }
    }

    $collabs = [];
    foreach ($values['collabs'] as $collab) {
        if (isset($collabsLabels[$collab])) {
            $collabs[] = $collabsLabels[$collab];
        }
    }

    header('Location: Liste_des_projets.php?' . http_build_query([
        'project_created' => 1,
        'nom_projet' => $values['nom_projet'],
        'client_label' => $clients[$values['client']] ?? 'Thales',
        'heures_incluses' => $values['heures_incluses'] === '' ? '0' : $values['heures_incluses'],
        'statut_projet_label' => $statuts[$values['statut_projet']] ?? 'Actif',
        'collabs' => $collabs
    ]));
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un projet — Gestion Tickets</title>
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <header>
    <div class="menu_du_haut">
      <h1 class="Tickets">Créer un projet</h1>
      <a class="bouton_deconnexion" href="Page_de_connexion.php">Déconnexion</a>
    </div>
  </header>

  <div class="layout">
    <aside class="sidebar">
      <nav class="sidebar_nav" aria-label="Navigation principale">
        <a href="Tableau_de_bord.php">Tableau de bord</a>
        <a href="Liste_des_projets.php">Projets</a>
        <a href="Creation_projet.php" aria-current="page">Créer un projet</a>
        <a href="Detail_projet.php">Détail projet</a>
        <a href="Edition_projet.php">Éditer projet</a>
        <a href="Liste_des_tickets.php">Tickets</a>
        <a href="Formulaire_de_création_de_ticket.php">Créer un ticket</a>
        <a href="Profil_utilisateur.php">Profil</a>
        <a href="Parametres.php">Paramètres</a>
      </nav>
    </aside>

    <main class="page_main main_tickets">
      <section class="card">
        <h2 class="card-title">Nouveau projet</h2>
      </section>

      <section class="card">
        <form action="Creation_projet.php" method="post">
          <fieldset class="form_block">
            <legend class="form_legend">Informations du projet</legend>

            <div class="form_grid">
              <div class="field">
                <label for="nom_projet">Nom du projet</label>
                <input id="nom_projet" name="nom_projet" type="text" required
                       placeholder="Ex : Refonte site vitrine" value="<?= e($values['nom_projet']) ?>">
              </div>

              <div class="field">
                <label for="client">Client</label>
                <select id="client" name="client" required>
                  <option value="">— Choisir —</option>
                  <option value="thales" <?= $values['client'] === 'thales' ? 'selected' : '' ?>>Thales</option>
                  <option value="roger" <?= $values['client'] === 'roger' ? 'selected' : '' ?>>Roger</option>
                  <option value="dji" <?= $values['client'] === 'dji' ? 'selected' : '' ?>>DJI</option>
                </select>
              </div>

              <div class="field form_grid_full">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Contexte, objectifs…"><?= e($values['description']) ?></textarea>
              </div>

              <div class="field">
                <label for="date_debut">Date de début</label>
                <input id="date_debut" name="date_debut" type="date" value="<?= e($values['date_debut']) ?>">
              </div>

              <div class="field">
                <label for="date_fin">Date de fin (optionnel)</label>
                <input id="date_fin" name="date_fin" type="date" value="<?= e($values['date_fin']) ?>">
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
            <legend class="form_legend">Contrat & gestion des heures</legend>

            <div class="form_grid">
              <div class="field">
                <label for="heures_incluses">Heures incluses</label>
                <input id="heures_incluses" name="heures_incluses" type="number" min="0" step="1"
                       placeholder="Ex : 50" value="<?= e($values['heures_incluses']) ?>">
              </div>

              <div class="field">
                <label for="taux_horaire">Taux horaire (heures supp.)</label>
                <input id="taux_horaire" name="taux_horaire" type="number" min="0" step="0.5"
                       placeholder="Ex : 80" value="<?= e($values['taux_horaire']) ?>">
              </div>

              <div class="field">
                <label for="validite_debut">Validité (début)</label>
                <input id="validite_debut" name="validite_debut" type="date" value="<?= e($values['validite_debut']) ?>">
              </div>

              <div class="field">
                <label for="validite_fin">Validité (fin)</label>
                <input id="validite_fin" name="validite_fin" type="date" value="<?= e($values['validite_fin']) ?>">
              </div>

              <div class="field form_grid_full">
                <label for="auto_facturable">Quand les heures incluses sont épuisées…</label>
                <select id="auto_facturable" name="auto_facturable">
                  <option value="auto" <?= $values['auto_facturable'] === 'auto' ? 'selected' : '' ?>>Marquer automatiquement les nouveaux tickets comme “facturables”</option>
                  <option value="manuel" <?= $values['auto_facturable'] === 'manuel' ? 'selected' : '' ?>>Laisser le choix au collaborateur</option>
                </select>
              </div>
            </div>
          </fieldset>

          <fieldset class="form_block">
            <legend class="form_legend">Collaborateurs assignés</legend>
            <p class="card-muted" style="margin-top: 0;">(Statique) Sélectionne les personnes qui travaillent sur le projet.</p>

            <div class="checks">
              <label class="check"><input type="checkbox" name="collabs[]" value="alex" <?= in_array('alex', $values['collabs'], true) ? 'checked' : '' ?>> <span>Alex (dev)</span></label>
              <label class="check"><input type="checkbox" name="collabs[]" value="sam" <?= in_array('sam', $values['collabs'], true) ? 'checked' : '' ?>> <span>Sam (support)</span></label>
              <label class="check"><input type="checkbox" name="collabs[]" value="chloe" <?= in_array('chloe', $values['collabs'], true) ? 'checked' : '' ?>> <span>Chloé (design)</span></label>
              <label class="check"><input type="checkbox" name="collabs[]" value="mohamed" <?= in_array('mohamed', $values['collabs'], true) ? 'checked' : '' ?>> <span>Mohamed (dev)</span></label>
            </div>
          </fieldset>

          <div class="form_actions">
            <button class="btn_primary" type="submit">Créer le projet</button>
            <a class="btn_link" href="Liste_des_projets.php">Annuler</a>
          </div>
        </form>
      </section>
    </main>
  </div>

</body>
</html>
