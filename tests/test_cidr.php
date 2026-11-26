<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/autoload.php';

use NetWorkbench\CidrCalculator;

$res = CidrCalculator::analyze('192.168.10.77/26');
if (!$res['valid'] or $res['network_address'] !== '192.168.10.64' or $res['broadcast_address'] !== '192.168.10.127' or $res['usable_hosts'] !== 62) {
    throw new RuntimeException('Unexpected /26 subnet boundary calculation');
}

// RFC 3021 /31 point-to-point check
$p2p = CidrCalculator::analyze('10.0.0.1/31');
if ($p2p['usable_hosts'] !== 2 or $p2p['first_usable'] !== '10.0.0.0' or $p2p['last_usable'] !== '10.0.0.1') {
    throw new RuntimeException('Expected RFC 3021 /31 link to yield 2 usable hosts');
}

echo "[PASS] test_cidr\n";
