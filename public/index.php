<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use NetWorkbench\CidrCalculator;
use NetWorkbench\OverlapAuditor;
use NetWorkbench\ViewInspector;
use NetWorkbench\ViewShell;
use NetWorkbench\ViewVlsmAndOverlaps;
use NetWorkbench\VlsmAllocator;

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($uriPath === '/assets/netpulse.css') {
    header('Content-Type: text/css; charset=utf-8');
    readfile(__DIR__ . '/assets/netpulse.css');
    exit;
}

$defaultCidr = '10.24.16.42/21';
$defaultSupernet = '10.50.0.0/22';
$defaultTiers = "eks-worker-nodes = 400\npostgres-primary-ha = 28\nredis-cache-cluster = 14\nbastion-mgmt = 4";
$defaultManifest = "prod-vpc-eu = 10.10.0.0/16\nstaging-vpc = 10.10.128.0/20\nanalytics-vpc = 10.20.0.0/16";

$tab = (string) ($_GET['tab'] ?? 'inspector');
$cidrInput = trim((string) ($_POST['cidr'] ?? ($_GET['cidr'] ?? $defaultCidr)));
$supernet = trim((string) ($_POST['supernet'] ?? $defaultSupernet));
$tiersText = trim((string) ($_POST['tiers'] ?? $defaultTiers));
$manifestText = trim((string) ($_POST['manifest'] ?? $defaultManifest));

$tierMap = [];
foreach (explode("\n", $tiersText) as $line) {
    if (str_contains($line, '=')) {
        [$k, $v] = explode('=', $line, 2);
        $tierMap[trim($k)] = (int) trim($v);
    }
}

$blockMap = [];
foreach (explode("\n", $manifestText) as $line) {
    if (str_contains($line, '=')) {
        [$k, $v] = explode('=', $line, 2);
        $blockMap[trim($k)] = trim($v);
    }
}

$cidrInfo = CidrCalculator::analyze($cidrInput);
$vlsmResult = VlsmAllocator::allocate($supernet, $tierMap);
$overlapAudit = OverlapAuditor::audit($blockMap);

$jsonPayload = (string) json_encode([
    'cidr_analysis' => $cidrInfo,
    'vlsm_plan' => $vlsmResult,
    'overlap_audit' => $overlapAudit,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

if ($uriPath === '/api/cidr') {
    header('Content-Type: application/json; charset=utf-8');
    echo $jsonPayload;
    exit;
}

if ($tab === 'vlsm') {
    $body = ViewVlsmAndOverlaps::renderVlsmTab($supernet, $tiersText, $vlsmResult);
} elseif ($tab === 'overlaps') {
    $body = ViewVlsmAndOverlaps::renderOverlapsTab($manifestText, $overlapAudit, $jsonPayload);
} else {
    $tab = 'inspector';
    $body = ViewInspector::render($cidrInput, $cidrInfo);
}

header('Content-Type: text/html; charset=utf-8');
echo ViewShell::render($tab, $cidrInfo, count($overlapAudit['overlaps']), $body);
