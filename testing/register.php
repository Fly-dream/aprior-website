<?php
declare(strict_types=1);
ini_set('display_errors', '0');
header('Cache-Control: no-store');
header('Content-Type: text/plain; charset=utf-8');
function stopRequest(int $code): void {
    http_response_code($code);
    exit("We couldn't record this request. Check the form or contact hi@aprior.ai.");
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') stopRequest(405);
if (!in_array($_SERVER['HTTP_ORIGIN'] ?? '', ['https://aprior.ai', 'https://www.aprior.ai'], true)) stopRequest(403);
if (($_POST['consent'] ?? '') !== 'yes' || !is_string($_POST['email'] ?? null)) stopRequest(400);
$email = strtolower(trim($_POST['email']));
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/^[a-z0-9][a-z0-9._+%\-]*@[a-z0-9.\-]+$/D', $email)) stopRequest(400);

// The private directory must exist outside the site document root.
umask(0077);
$file = dirname(__DIR__, 2) . '/aprior-test-requests/android.tsv';
$handle = fopen($file, 'c+');
if (!$handle || !flock($handle, LOCK_EX)) stopRequest(503);
$count = 0;
$exists = false;
while (($line = fgets($handle)) !== false) {
    $count++;
    if (explode("\t", $line)[0] === $email) $exists = true;
}
if (!$exists) {
    if ($count >= 100) stopRequest(503);
    $row = $email . "\t" . gmdate('c') . "\tconsent-v1\n";
    if (fwrite($handle, $row) !== strlen($row) || !fflush($handle)) stopRequest(503);
}
fclose($handle);
header('Location: /testing/thanks.html', true, 303);
