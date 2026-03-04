<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$JOBS_FILE = '/home/perco/.openclaw/cron/jobs.json';

function formatMs(int|null $ms, string $tz = 'Europe/Paris'): string|null {
    if ($ms === null) return null;
    $dt = new DateTime('@' . intdiv($ms, 1000));
    $dt->setTimezone(new DateTimeZone($tz));
    return $dt->format('d/m/Y H:i');
}

function timeAgo(int|null $ms): string|null {
    if ($ms === null) return null;
    $diff = time() - intdiv($ms, 1000);
    if ($diff < 60) return "il y a {$diff}s";
    if ($diff < 3600) return "il y a " . intdiv($diff, 60) . "min";
    if ($diff < 86400) return "il y a " . intdiv($diff, 3600) . "h";
    return "il y a " . intdiv($diff, 86400) . "j";
}

function timeUntil(int|null $ms): string|null {
    if ($ms === null) return null;
    $diff = intdiv($ms, 1000) - time();
    if ($diff < 0) return "dépassé";
    if ($diff < 60) return "dans {$diff}s";
    if ($diff < 3600) return "dans " . intdiv($diff, 60) . "min";
    if ($diff < 86400) return "dans " . intdiv($diff, 3600) . "h";
    $days = intdiv($diff, 86400);
    return "dans {$days}j";
}

if (!file_exists($JOBS_FILE)) {
    http_response_code(500);
    echo json_encode(['error' => 'jobs.json introuvable : ' . $JOBS_FILE]);
    exit;
}

$raw = file_get_contents($JOBS_FILE);
$data = json_decode($raw, true);

if (!$data || !isset($data['jobs'])) {
    http_response_code(500);
    echo json_encode(['error' => 'Format JSON invalide']);
    exit;
}

$filter = $_GET['filter'] ?? 'all'; // all | enabled | disabled

$jobs = [];
foreach ($data['jobs'] as $job) {
    $enabled = $job['enabled'] ?? false;
    if ($filter === 'enabled' && !$enabled) continue;
    if ($filter === 'disabled' && $enabled) continue;

    $schedule = $job['schedule'] ?? [];
    $state = $job['state'] ?? [];
    $payload = $job['payload'] ?? [];

    $nextRunAtMs = $state['nextRunAtMs'] ?? null;
    $lastRunAtMs = $state['lastRunAtMs'] ?? null;
    $lastStatus  = $state['lastStatus'] ?? null;

    // Schedule label
    if ($schedule['kind'] === 'cron') {
        $scheduleLabel = 'cron: ' . ($schedule['expr'] ?? '?');
        $scheduleTz    = $schedule['tz'] ?? 'UTC';
    } else {
        $scheduleLabel = 'at: ' . (isset($schedule['at']) ? (new DateTime($schedule['at']))->setTimezone(new DateTimeZone('Europe/Paris'))->format('d/m/Y H:i') : '?');
        $scheduleTz    = 'Europe/Paris';
    }

    // Message preview
    $msg = $payload['message'] ?? '';
    $msgPreview = mb_strlen($msg) > 80 ? mb_substr($msg, 0, 77) . '…' : $msg;

    $jobs[] = [
        'id'             => $job['id'],
        'name'           => $job['name'],
        'enabled'        => $enabled,
        'deleteAfterRun' => $job['deleteAfterRun'] ?? false,
        'scheduleKind'   => $schedule['kind'] ?? 'unknown',
        'scheduleLabel'  => $scheduleLabel,
        'scheduleTz'     => $scheduleTz,
        'nextRunAtMs'    => $nextRunAtMs,
        'nextRunFmt'     => formatMs($nextRunAtMs),
        'nextRunRel'     => timeUntil($nextRunAtMs),
        'lastRunAtMs'    => $lastRunAtMs,
        'lastRunFmt'     => formatMs($lastRunAtMs),
        'lastRunRel'     => timeAgo($lastRunAtMs),
        'lastStatus'     => $lastStatus,
        'payloadKind'    => $payload['kind'] ?? '',
        'message'        => $msg,
        'messagePreview' => $msgPreview,
        'deliveryChannel' => $job['delivery']['channel'] ?? '',
        'createdAtMs'    => $job['createdAtMs'] ?? null,
        'createdFmt'     => formatMs($job['createdAtMs'] ?? null),
    ];
}

// Stats
$total    = count($data['jobs']);
$enabled  = count(array_filter($data['jobs'], fn($j) => $j['enabled'] ?? false));
$disabled = $total - $enabled;
$errors   = 0;
foreach ($data['jobs'] as $j) {
    if (($j['state']['lastStatus'] ?? null) === 'error') $errors++;
}

echo json_encode([
    'version' => $data['version'] ?? 1,
    'stats' => [
        'total'    => $total,
        'enabled'  => $enabled,
        'disabled' => $disabled,
        'errors'   => $errors,
    ],
    'filter' => $filter,
    'count'  => count($jobs),
    'jobs'   => $jobs,
]);
