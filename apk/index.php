<?php
// 短連結：永遠指向 PocketBase 內最新的 APK 檔案
// https://member.macauaog.org/download/apk/  (或經 /apk 轉入)
declare(strict_types=1);

$recordId = 'aogmemberapk001';
$api = 'https://member.macauaog.org/api/collections/downloads/records/' . $recordId;

$ctx = stream_context_create([
    'http' => ['timeout' => 5, 'header' => "Accept: application/json\r\n"],
    'ssl'  => ['verify_peer' => true, 'verify_peer_name' => true],
]);

$raw = @file_get_contents($api, false, $ctx);
$data = $raw ? json_decode($raw, true) : null;

if (is_array($data) && !empty($data['file']) && !empty($data['id'])) {
    $target = 'https://member.macauaog.org/api/files/downloads/'
        . rawurlencode((string)$data['id']) . '/'
        . rawurlencode((string)$data['file']);
    header('Cache-Control: no-store, max-age=0');
    header('Location: ' . $target, true, 302);
    exit;
}

http_response_code(503);
header('Content-Type: text/html; charset=utf-8');
?><!doctype html>
<html lang="zh-Hant"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>暫時未能下載</title>
<style>body{font-family:"Noto Sans TC",sans-serif;background:#f9f9f9;color:#011835;
display:grid;place-items:center;min-height:100vh;margin:0;padding:24px;text-align:center}
a{color:#008a20}</style></head>
<body><div>
<h2>暫時未能取得下載連結</h2>
<p>請稍後再試，或到 <a href="/download/">下載頁</a> 手動下載。</p>
</div></body></html>
