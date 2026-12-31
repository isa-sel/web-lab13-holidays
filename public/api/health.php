<?php

declare(strict_types=1);

/* GET api/health.php -> which commit is live. Render and Railway set these variables themselves. */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$commit = getenv('RENDER_GIT_COMMIT') ?: getenv('RAILWAY_GIT_COMMIT_SHA') ?: 'local';

echo json_encode(['status' => 'ok', 'commit' => substr($commit, 0, 7)]);
