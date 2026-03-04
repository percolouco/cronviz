# CronViz 🕐

Dashboard web pour visualiser les jobs cron OpenClaw de Perco.

## Stack

- PHP 8 (lecture directe du JSON, pas de BDD)
- Bootstrap 5.3 + Bootstrap Icons (CDN)
- Vanilla JS (fetch, rendu dynamique)

## Lancement

```bash
nohup php -S 0.0.0.0:9100 -t /home/perco/projects/cronviz/ > /tmp/cronviz-php.log 2>&1 &
```

## Accès

- Local : http://localhost:9100
- Réseau : http://192.168.1.29:9100

## Fichiers

| Fichier | Description |
|---------|-------------|
| `index.php` | Dashboard principal |
| `api.php` | API JSON — lecture jobs.json |
| `assets/style.css` | Dark theme custom |
| `assets/app.js` | Frontend JS — fetch, filtres, modal, auto-refresh 30s |

## Fonctionnalités

- Liste de tous les jobs cron avec nom, statut, schedule, prochaine exécution
- Badge coloré (actif/désactivé/erreur)
- Filtre par statut (tous / actifs / désactivés)
- Recherche en temps réel
- Modal de détail par job
- Auto-refresh toutes les 30 secondes
- Design dark theme cohérent avec AgentStats

## Source de données

`/home/perco/.openclaw/cron/jobs.json`

## Repo Gitea

http://192.168.1.29:3500/perco/cronviz
