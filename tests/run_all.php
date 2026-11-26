<?php

declare(strict_types=1);

foreach (glob(__DIR__ . '/test_*.php') ?: [] as $file) {
    require $file;
}
echo "All NetMask PHP 8 test suites passed cleanly.\n";
