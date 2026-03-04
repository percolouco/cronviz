<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CronViz — OpenClaw Cron Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark border-bottom border-secondary sticky-top">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">
      <i class="bi bi-clock-history text-primary me-2"></i>CronViz
    </span>
    <span class="text-muted small">OpenClaw Cron Dashboard</span>
    <span class="ms-auto text-muted small" id="lastRefresh">—</span>
    <button class="btn btn-sm btn-outline-secondary ms-2" onclick="loadJobs()">
      <i class="bi bi-arrow-clockwise"></i>
    </button>
  </div>
</nav>

<div class="container-fluid py-4 px-4">

  <!-- STATS CARDS -->
  <div class="row g-3 mb-4" id="statsRow">
    <div class="col-6 col-md-3">
      <div class="card bg-dark border-secondary text-center stat-card">
        <div class="card-body py-3">
          <div class="display-6 fw-bold text-white" id="statTotal">—</div>
          <div class="text-muted small">Total jobs</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card bg-dark border-success text-center stat-card">
        <div class="card-body py-3">
          <div class="display-6 fw-bold text-success" id="statEnabled">—</div>
          <div class="text-muted small">Actifs</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card bg-dark border-secondary text-center stat-card">
        <div class="card-body py-3">
          <div class="display-6 fw-bold text-secondary" id="statDisabled">—</div>
          <div class="text-muted small">Désactivés</div>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card bg-dark border-danger text-center stat-card">
        <div class="card-body py-3">
          <div class="display-6 fw-bold text-danger" id="statErrors">—</div>
          <div class="text-muted small">Erreurs</div>
        </div>
      </div>
    </div>
  </div>

  <!-- FILTER BAR -->
  <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
    <div class="btn-group" role="group">
      <button class="btn btn-sm btn-outline-primary active" id="filterAll" onclick="setFilter('all')">
        <i class="bi bi-list-ul me-1"></i>Tous
      </button>
      <button class="btn btn-sm btn-outline-success" id="filterEnabled" onclick="setFilter('enabled')">
        <i class="bi bi-check-circle me-1"></i>Actifs
      </button>
      <button class="btn btn-sm btn-outline-secondary" id="filterDisabled" onclick="setFilter('disabled')">
        <i class="bi bi-pause-circle me-1"></i>Désactivés
      </button>
    </div>
    <div class="ms-auto">
      <input type="text" class="form-control form-control-sm bg-dark text-light border-secondary"
             id="searchInput" placeholder="🔍 Rechercher un job…" oninput="filterTable()" style="min-width:220px">
    </div>
  </div>

  <!-- TABLE -->
  <div class="card bg-dark border-secondary">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-dark table-hover table-sm mb-0 align-middle">
          <thead class="table-header">
            <tr>
              <th class="ps-3">Job</th>
              <th>Statut</th>
              <th>Schedule</th>
              <th>Prochaine exécution</th>
              <th>Dernière exécution</th>
              <th>Message</th>
              <th class="pe-3">Options</th>
            </tr>
          </thead>
          <tbody id="jobsTableBody">
            <tr><td colspan="7" class="text-center py-4 text-muted">Chargement…</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer border-secondary text-muted small d-flex justify-content-between">
      <span id="jobCount">0 jobs</span>
      <span>Auto-refresh: 30s</span>
    </div>
  </div>

</div>

<!-- MODAL détail -->
<div class="modal fade" id="jobModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content bg-dark border-secondary">
      <div class="modal-header border-secondary">
        <h5 class="modal-title" id="modalTitle">Détail du job</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalBody">—</div>
      <div class="modal-footer border-secondary">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
