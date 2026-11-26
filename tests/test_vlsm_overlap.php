<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use NetWorkbench\OverlapAuditor;
use NetWorkbench\VlsmAllocator;

$vlsm = VlsmAllocator::allocate('10.0.0.0/24', [
    'app' => 100,
    'db' => 25,
]);
if (!$vlsm['valid'] or $vlsm['allocations'][0]['cidr'] !== '10.0.0.0/25' or $vlsm['allocations'][1]['cidr'] !== '10.0.0.128/27') {
    throw new RuntimeException('Unexpected VLSM greedy subnet allocation');
}

$audit = OverlapAuditor::audit([
    'vpc-main' => '10.10.0.0/16',
    'vpc-sub' => '10.10.5.0/24',
]);
if (count($audit['overlaps']) !== 1) {
    throw new RuntimeException('Expected 1 overlap between 10.10.0.0/16 and 10.10.5.0/24');
}

echo "[PASS] test_vlsm_overlap\n";
