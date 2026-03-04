// CronViz — Frontend JS
let currentFilter = 'all';
let allJobs = [];
let modal;

document.addEventListener('DOMContentLoaded', () => {
  modal = new bootstrap.Modal(document.getElementById('jobModal'));
  loadJobs();
  setInterval(loadJobs, 30000);
});

function setFilter(f) {
  currentFilter = f;
  ['All', 'Enabled', 'Disabled'].forEach(n => {
    document.getElementById('filter' + n).classList.remove('active');
  });
  document.getElementById('filter' + f.charAt(0).toUpperCase() + f.slice(1)).classList.add('active');
  loadJobs();
}

async function loadJobs() {
  try {
    const res = await fetch(`api.php?filter=${currentFilter}&_=${Date.now()}`);
    if (!res.ok) throw new Error('HTTP ' + res.status);
    const data = await res.json();

    if (data.error) {
      showError(data.error);
      return;
    }

    // Update stats
    document.getElementById('statTotal').textContent    = data.stats.total;
    document.getElementById('statEnabled').textContent  = data.stats.enabled;
    document.getElementById('statDisabled').textContent = data.stats.disabled;
    document.getElementById('statErrors').textContent   = data.stats.errors;

    allJobs = data.jobs;
    renderTable(allJobs);

    const now = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    document.getElementById('lastRefresh').textContent = 'MAJ ' + now;
  } catch (e) {
    console.error(e);
    document.getElementById('jobsTableBody').innerHTML =
      `<tr><td colspan="7" class="text-center text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>${e.message}</td></tr>`;
  }
}

function filterTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  if (!q) {
    renderTable(allJobs);
    return;
  }
  const filtered = allJobs.filter(j =>
    j.name.toLowerCase().includes(q) ||
    j.message.toLowerCase().includes(q) ||
    j.scheduleLabel.toLowerCase().includes(q)
  );
  renderTable(filtered);
}

function renderTable(jobs) {
  const tbody = document.getElementById('jobsTableBody');
  document.getElementById('jobCount').textContent = `${jobs.length} job${jobs.length !== 1 ? 's' : ''}`;

  if (jobs.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Aucun job à afficher</td></tr>';
    return;
  }

  tbody.innerHTML = jobs.map(j => {
    // Status badge
    const statusBadge = j.enabled
      ? `<span class="badge badge-enabled"><i class="bi bi-play-fill me-1"></i>actif</span>`
      : `<span class="badge badge-disabled"><i class="bi bi-pause-fill me-1"></i>désactivé</span>`;

    // Last status badge
    let lastBadge = '';
    if (j.lastStatus === 'error') {
      lastBadge = `<span class="badge badge-error ms-1"><i class="bi bi-x-circle me-1"></i>error</span>`;
    } else if (j.lastStatus === 'ok') {
      lastBadge = `<span class="badge badge-ok ms-1"><i class="bi bi-check-circle me-1"></i>ok</span>`;
    }

    // Schedule badge
    const schedBadge = j.scheduleKind === 'cron'
      ? `<span class="badge badge-cron"><i class="bi bi-repeat me-1"></i>${escHtml(j.scheduleLabel.replace('cron: ', ''))}</span>`
      : `<span class="badge badge-at"><i class="bi bi-calendar-event me-1"></i>${escHtml(j.scheduleLabel.replace('at: ', ''))}</span>`;

    // Next run
    const isSoon = j.nextRunAtMs && (j.nextRunAtMs - Date.now()) < 86400000; // < 24h
    const isPast  = j.nextRunAtMs && j.nextRunAtMs < Date.now();
    const nextRunClass = isPast ? 'time-past' : (isSoon ? 'soon' : '');
    const nextRun = j.nextRunFmt
      ? `<div class="${nextRunClass}"><div class="time-fmt">${escHtml(j.nextRunFmt)}</div><div class="time-rel">${escHtml(j.nextRunRel || '')}</div></div>`
      : '<span class="text-muted">—</span>';

    // Last run
    const lastRun = j.lastRunFmt
      ? `<div class="time-fmt">${escHtml(j.lastRunFmt)}</div><div class="time-rel">${escHtml(j.lastRunRel || '')}</div>`
      : '<span class="text-muted small">jamais</span>';

    // Delete after run
    const deleteTag = j.deleteAfterRun
      ? `<span class="badge bg-secondary ms-1" title="Supprimé après exécution"><i class="bi bi-trash3"></i></span>`
      : '';

    return `<tr>
      <td class="ps-3">
        <span class="job-name" onclick='showDetail(${JSON.stringify(j)})'>${escHtml(j.name)}</span>
        ${deleteTag}
      </td>
      <td>${statusBadge}${lastBadge}</td>
      <td>${schedBadge}</td>
      <td>${nextRun}</td>
      <td>${lastRun}</td>
      <td><div class="msg-preview" title="${escHtml(j.message)}">${escHtml(j.messagePreview)}</div></td>
      <td class="pe-3">
        <button class="btn btn-outline-info btn-detail btn-sm" onclick='showDetail(${JSON.stringify(j)})'>
          <i class="bi bi-info-circle"></i>
        </button>
      </td>
    </tr>`;
  }).join('');
}

function showDetail(job) {
  document.getElementById('modalTitle').textContent = '📋 ' + job.name;

  const rows = [
    ['ID', job.id],
    ['Nom', job.name],
    ['Statut', job.enabled ? '✅ Actif' : '⏸ Désactivé'],
    ['Schedule', job.scheduleLabel + (job.scheduleTz ? ` (${job.scheduleTz})` : '')],
    ['Prochaine exécution', job.nextRunFmt ? `${job.nextRunFmt} (${job.nextRunRel})` : '—'],
    ['Dernière exécution', job.lastRunFmt ? `${job.lastRunFmt} (${job.lastRunRel})` : 'jamais'],
    ['Dernier statut', job.lastStatus || '—'],
    ['Suppression auto', job.deleteAfterRun ? 'Oui (deleteAfterRun)' : 'Non'],
    ['Type payload', job.payloadKind],
    ['Canal delivery', job.deliveryChannel],
    ['Créé le', job.createdFmt || '—'],
    ['Message', job.message],
  ];

  document.getElementById('modalBody').innerHTML = rows.map(([k, v]) =>
    `<div class="detail-row"><span class="detail-key">${escHtml(k)}</span><span class="detail-val">${escHtml(String(v ?? '—'))}</span></div>`
  ).join('');

  modal.show();
}

function showError(msg) {
  document.getElementById('jobsTableBody').innerHTML =
    `<tr><td colspan="7" class="text-center text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>${escHtml(msg)}</td></tr>`;
}

function escHtml(s) {
  return String(s)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}
