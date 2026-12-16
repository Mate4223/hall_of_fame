<?php
require __DIR__.'/../private/store.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); echo '{"error":"Method not allowed"}'; exit; }
try { echo json_encode(publicData(readDb()),JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR); }
catch(Throwable $e){error_log($e->getMessage());http_response_code(500);echo '{"error":"Az adatok nem elérhetők."}';}
