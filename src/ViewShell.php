<?php

declare(strict_types=1);

namespace NetWorkbench;

final class ViewShell
{
    public static function esc(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param array<string, mixed> $cidrInfo
     */
    public static function render(string $activeTab, array$cidrInfo, int $overlapCount, string$innerHtml): string
    {
        $tabs = [ 'inspector' => 'CIDR & Binary Bitmask Inspector', 'vlsm' => 'VLSM Subnet Partitioner', 'overlaps' => 'VPC Route Overlap & JSON API', ];$nav = '';
        foreach ($tabs as$slug => $label) {$cls = $slug ===$activeTab ? 'active' : '';
            $nav .= '<a href="/?tab=' . $slug . '" class="' . $cls . '">' . self::esc($label) . '</a>';
        }

        $valid = (bool) ($cidrInfo['valid'] ?? false);
        $normCidr = $valid ? (string) $cidrInfo['normalized_cidr'] : 'INVALID CIDR';
        $usable =$valid ? number_format((int) $cidrInfo['usable_hosts']) : '0';$scope = $valid ? ((bool) $cidrInfo['is_rfc1918'] ? 'RFC 1918 PRIVATE' : 'PUBLIC ROUTABLE') : 'N/A';

        return '<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NetMask // Stateless PHP 8 CIDR, VLSM &amp; Route Overlap Studio</title>
  <link rel="stylesheet" href="/assets/netpulse.css" />
</head>
<body>
  <header class="topbar">
    <div class="brand">NET<span>MASK</span> // STATELESS IPv4 CIDR, VLSM &amp; ROUTE AUDITOR</div>
    <nav class="nav-tabs">' . $nav . '</nav>
  </header>
  <main class="container">
    <section class="kpi-grid">
      <div class="card">
        <div class="kpi-label">Normalized Network CIDR</div>
        <div class="kpi-val cyan">' . self::esc($normCidr) . '</div>
      </div>
      <div class="card">
        <div class="kpi-label">Usable Host Capacity</div>
        <div class="kpi-val emerald">' . self::esc($usable) . ' hosts</div>
      </div>
      <div class="card">
        <div class="kpi-label">Address Scope</div>
        <div class="kpi-val amber" style="font-size:1.1rem; margin-top:0.45rem;">' . self::esc($scope) . '</div>
      </div>
      <div class="card">
        <div class="kpi-label">VPC Route Collisions</div>
        <div class="kpi-val ' . ($overlapCount > 0 ? 'coral' : 'emerald') . '">' . $overlapCount . ' conflicts</div>
      </div>
    </section>
    ' . $innerHtml . '
  </main>
</body>
</html>';
    }
}
