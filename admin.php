<?php require 'config.php';
if (($_GET['p'] ?? '') !== $ADMIN_PASS) { http_response_code(401); die('401 — ?p=PASSWORD'); }
$files = glob($LOG_DIR . '/*.json'); usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
echo '<meta charset="utf-8"><body style="font:12.5px/1.5 monospace;background:#111;color:#0f0;padding:16px">';
echo '<h3 style="color:#fff">' . count($files) . ' hits</h3>';
foreach (array_slice($files, 0, 200) as $f)
  echo '<pre style="border-bottom:1px solid #333;padding:8px 0">' . htmlspecialchars(file_get_contents($f)) . '</pre>';