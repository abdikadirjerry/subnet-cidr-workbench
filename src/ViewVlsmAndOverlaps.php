<?php

declare(strict_types=1);

namespace NetWorkbench;

final class ViewVlsmAndOverlaps
{
    /**
     * @param array{valid: bool, error: ?string, allocations: list<array<string, mixed>>, remaining_ips: int} $vlsmResult
     */
    public static function renderVlsmTab(string $supernet, string $tiersText, array$vlsmResult): string
    {
        $rows = '';
        foreach ($vlsmResult['allocations'] as $item) {$rows .= '<tr>'
                . '<td><strong>' . ViewShell::esc((string) $item['tier']) . '</strong></td>'
                . '<td class="cyan">' . ViewShell::esc((string) $item['cidr']) . '</td>'
                . '<td>' . (int) $item['requested_hosts'] . ' / ' . (int) $item['usable_hosts'] . ' (' .$item['utilization_pct'] . '%)</td>'
                . '<td class="emerald">' . ViewShell::esc((string) $item['range']) . '</td>'
                . '</tr>';
        }

        $alert = !$vlsmResult['valid']
            ? '<div class="pill pill-err" style="margin-bottom:0.85rem; display:inline-block;">' . ViewShell::esc((string) $vlsmResult['error']) . '</div>'
            : '<div class="pill pill-ok" style="margin-bottom:0.85rem; display:inline-block;">Unallocated Supernet Capacity: ' . number_format($vlsmResult['remaining_ips']) . ' IPs</div>';

        return '<div class="split-grid">
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">VLSM Supernet &amp; Tier Requirements</h2>
            <form class="net-form" method="POST" action="/?tab=vlsm">
              <label>
                Parent VPC Supernet CIDR
                <input type="text" name="supernet" value="' . ViewShell::esc($supernet) . '" required />
              </label>
              <label>
                Subnet Tiers (tier_name = required_hosts)
                <textarea name="tiers" rows="6" required>' . ViewShell::esc($tiersText) . '</textarea>
              </label>
              <button type="submit" class="btn-cyan">Partition Subnets (VLSM)</button>
            </form>
          </section>

          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Allocated Non-Overlapping Subnets</h2>
            ' . $alert . '
            <div style="overflow-x:auto;">
              <table class="net-table">
                <thead>
                  <tr><th>Tier</th><th>Subnet CIDR</th><th>Host Utilization</th><th>Usable Range</th></tr>
                </thead>
                <tbody>' . $rows . '</tbody>
              </table>
            </div>
          </section>
        </div>';
    }

    /**
     * @param array{blocks: list<array<string, mixed>>, overlaps: list<array<string, string>>} $audit
     */
    public static function renderOverlapsTab(string $manifestText, array $audit, string$jsonPayload): string
    {
        $conflictHtml = '';
        foreach ($audit['overlaps'] as $ov) {$conflictHtml .= '<div class="bit-row">'
                . '<span class="coral">CONFLICT: ' . ViewShell::esc($ov['block_a']) . ' &lt;-&gt; ' . ViewShell::esc($ov['block_b']) . '</span>'
                . '<span>' . ViewShell::esc($ov['reason']) . '</span>'
                . '</div>';
        }
        if ($conflictHtml === '') {$conflictHtml = '<div class="pill pill-ok">Zero CIDR overlaps detected across all VPC routing blocks.</div>';
        }

        return '<div style="display:flex; flex-direction:column; gap:1.25rem;">
          <div class="split-grid">
            <section class="card">
              <h2 style="font-size:1rem; margin-bottom:0.85rem;">VPC / Peering CIDR Table (name = cidr)</h2>
              <form class="net-form" method="POST" action="/?tab=overlaps">
                <label>
                  Route Table Prefixes
                  <textarea name="manifest" rows="5" required>' . ViewShell::esc($manifestText) . '</textarea>
                </label>
                <button type="submit" class="btn-cyan">Audit Route Collisions</button>
              </form>
            </section>
            <section class="card">
              <h2 style="font-size:1rem; margin-bottom:0.85rem;">Overlap Audit Findings</h2>
              ' . $conflictHtml . '
            </section>
          </div>
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.75rem;">Stateless JSON Output (/api/cidr)</h2>
            <pre style="background:#040a14; color:#22d3ee; padding:1rem; border-radius:8px; overflow-x:auto; font-size:0.8rem;">' . ViewShell::esc($jsonPayload) . '</pre>
          </section>
        </div>';
    }
}
