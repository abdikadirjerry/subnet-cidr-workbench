<?php

declare(strict_types=1);

namespace NetWorkbench;

final class VlsmAllocator
{
    /**
     * @param array<string, int> $tierHostCounts
     * @return array{valid: bool, error: ?string, allocations: list<array<string, mixed>>, remaining_ips: int}
     */
    public static function allocate(string $supernetCidr, array $tierHostCounts): array
    {
        $base = CidrCalculator::analyze($supernetCidr);
        if (!$base['valid']) {
            return [
                'valid' => false,
                'error' => (string) $base['error'],
                'allocations' => [],
                'remaining_ips' => 0,
            ];
        }

        arsort($tierHostCounts, SORT_NUMERIC);

        $cursor = (int) $base['network_int'];
        $limit = (int) $base['broadcast_int'];
        $allocations = [];

        foreach ($tierHostCounts as $tierName => $neededHosts) {
            $hosts = max(1, (int) $neededHosts);
            $hostBits = 2;
            while ((2 ** $hostBits) - 2 < $hosts and $hostBits <= 30) {
                $hostBits++;
            }

            $prefix = 32 - $hostBits;
            $blockSize = 2 ** $hostBits;

            $remainder = $cursor % $blockSize;
            if ($remainder !== 0) {
                $cursor += ($blockSize - $remainder);
            }

            if (($cursor + $blockSize - 1) > $limit) {
                return [
                    'valid' => false,
                    'error' => "Supernet {$base['normalized_cidr']} exhausted while allocating '{$tierName}' ({$hosts} hosts).",
                    'allocations' => $allocations,
                    'remaining_ips' => max(0, ($limit - $cursor) + 1),
                ];
            }

            $subnetCidr = long2ip($cursor) . '/' . $prefix;
            $details = CidrCalculator::analyze($subnetCidr);
            $allocations[] = [
                'tier' => $tierName,
                'requested_hosts' => $hosts,
                'cidr' => $details['normalized_cidr'],
                'subnet_mask' => $details['subnet_mask'],
                'usable_hosts' => $details['usable_hosts'],
                'range' => $details['first_usable'] . ' - ' . $details['last_usable'],
                'broadcast' => $details['broadcast_address'],
                'utilization_pct' => round(($hosts / max(1, (int) $details['usable_hosts'])) * 100, 1),
            ];

            $cursor += $blockSize;
        }

        return [
            'valid' => true,
            'error' => null,
            'allocations' => $allocations,
            'remaining_ips' => max(0, ($limit - $cursor) + 1),
        ];
    }
}
