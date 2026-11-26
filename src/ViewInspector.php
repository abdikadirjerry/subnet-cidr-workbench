<?php

declare(strict_types=1);

namespace NetWorkbench;

final class ViewInspector
{
    /**
     * @param array<string, mixed> $info
     */
    public static function render(string $cidrInput, array$info): string
    {
        if (!($info['valid'] ?? false)) {
            $detailHtml = '<div class="pill pill-err">' . ViewShell::esc((string) ($info['error'] ?? 'Invalid CIDR')) . '</div>';
        } else {
            $detailHtml = '
            <table class="net-table" style="margin-bottom:1rem;">
              <tbody>
                <tr><td>Network Address</td><td class="cyan">' . ViewShell::esc((string) $info['network_address']) . '</td></tr>
                <tr><td>Usable Host Range</td><td class="emerald">' . ViewShell::esc((string) $info['first_usable'] . '  ->  ' . (string)$info['last_usable']) . '</td></tr>
                <tr><td>Broadcast Address</td><td class="amber">' . ViewShell::esc((string) $info['broadcast_address']) . '</td></tr>
                <tr><td>Subnet Mask</td><td>' . ViewShell::esc((string) $info['subnet_mask']) . ' (/' . (int)$info['prefix'] . ')</td></tr>
                <tr><td>Wildcard Mask (ACL)</td><td>' . ViewShell::esc((string) $info['wildcard_mask']) . '</td></tr>
                <tr><td>Total / Usable IPs</td><td>' . number_format((int) $info['total_addresses']) . ' total / ' . number_format((int) $info['usable_hosts']) . ' usable (' . ViewShell::esc((string) $info['ip_class']) . ')</td></tr>
              </tbody>
            </table>
            <div class="kpi-label" style="margin-bottom:0.45rem;">32-Bit Dotted Binary Bitmask Breakdown</div>
            <div class="bit-row"><span>Input IPv4</span><span class="cyan">' . ViewShell::esc((string) $info['binary_ip']) . '</span></div>
            <div class="bit-row"><span>Netmask</span><span class="amber">' . ViewShell::esc((string) $info['binary_mask']) . '</span></div>
            <div class="bit-row"><span>Network ID</span><span class="emerald">' . ViewShell::esc((string) $info['binary_network']) . '</span></div>';
        }

        return '<div class="split-grid">
          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Inspect IPv4 CIDR Block</h2>
            <form class="net-form" method="POST" action="/?tab=inspector">
              <label>
                IPv4 Address / Prefix Length
                <input type="text" name="cidr" value="' . ViewShell::esc($cidrInput) . '" placeholder="10.24.16.42/21" required />
              </label>
              <button type="submit" class="btn-cyan">Calculate Network Boundaries</button>
            </form>
          </section>

          <section class="card">
            <h2 style="font-size:1rem; margin-bottom:0.85rem;">Subnet Boundaries &amp; Bitwise Masks</h2>
            ' . $detailHtml . '
          </section>
        </div>';
    }
}
