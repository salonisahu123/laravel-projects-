<?php
/**
 * EasyTimePro / BioTime to Runtime HRMS Sync Agent (PHP CLI Version)
 */

// CONFIGURATION
$hrmsApiUrl = "https://somya.acttconnect.com/api/biometric/sync"; // Live Server
$hrmsSyncPin = "0000";

$dbHost = "127.0.0.1";
$dbPort = "5432";
$dbName = "easytime"; // Confirmed from attwin
$dbUser = "postgres";
$dbPass = "123456"; // Confirmed from attwin

$stateFile = __DIR__ . '/last_sync_id.txt';
$lastId = file_exists($stateFile) ? (int)trim(file_get_contents($stateFile)) : 0;

echo "[EASYTIMEPRO SYNC] Connecting to PostgreSQL {$dbHost}:{$dbPort}/{$dbName}...\n";

try {
    $dsn = "pgsql:host={$dbHost};port={$dbPort};dbname={$dbName}";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    echo "[ERROR] Database connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Fetch new punches
$sql = "SELECT c.id, COALESCE(u.badgenumber, CAST(c.userid AS text)) AS biometric_code, 
               c.checktime, COALESCE(c.sn, '') AS sn, COALESCE(c.checktype, '') AS checktype 
        FROM checkinout c 
        LEFT JOIN userinfo u ON u.userid = c.userid 
        WHERE c.id > :last_id 
        ORDER BY c.id ASC LIMIT 500";

$stmt = $pdo->prepare($sql);
$stmt->execute([':last_id' => $lastId]);
$rows = $stmt->fetchAll();

if (empty($rows)) {
    echo "[INFO] No new punches to sync. (Last ID: {$lastId})\n";
    exit(0);
}

$logs = [];
$maxId = $lastId;

foreach ($rows as $r) {
    $logs[] = [
        'biometric_code' => trim($r['biometric_code']),
        'punch_time' => $r['checktime'],
        'sn' => trim($r['sn']),
        'checktype' => trim($r['checktype']),
    ];
    if ($r['id'] > $maxId) {
        $maxId = (int)$r['id'];
    }
}

// Send to HRMS
$topSn = !empty($logs[0]['sn']) ? $logs[0]['sn'] : 'CRJP231160049';
$payload = json_encode([
    'sync_code' => $topSn,
    'sync_pin' => $hrmsSyncPin,
    'logs' => $logs
]);

$ch = curl_init($hrmsApiUrl);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode >= 200 && $httpCode < 300) {
    file_put_contents($stateFile, $maxId);
    echo "[SUCCESS] Synced " . count($logs) . " punches to HRMS. Checkpoint updated to ID {$maxId}.\n";
} else {
    echo "[FAILED] HRMS returned HTTP {$httpCode}: {$response}\n";
}
