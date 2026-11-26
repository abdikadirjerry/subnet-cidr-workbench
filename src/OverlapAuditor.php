<?php

declare(strict_types=1);

namespace NetWorkbench;

final class OverlapAuditor
{
    /**
     * @param array<string, string> $namedBlocks
     * @return array{blocks: list<array<string, mixed>>, overlaps: list<array<string, string>>}
     */
    public static function audit(array $namedBlocks): array
    {
        $parsed = [];
        foreach ($namedBlocks as $label =>$cidr) {
            $info = CidrCalculator::analyze($cidr);
            if ($info['valid']) {$parsed[] = [
                    'label' => $label,
                    'cidr' => (string) $info['normalized_cidr'],
                    'start' => (int) $info['network_int'],
                    'end' => (int) $info['broadcast_int'],
                    'usable_hosts' => (int) $info['usable_hosts'],
                ];
            }
        }

        $overlaps = [];
        $count = count($parsed);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $a =$parsed[$i];$b = $parsed[$j];
                if ($a['start'] <= $b['end'] and$b['start'] <= $a['end']) {$overlaps[] = [
                        'block_a' => "{$a['label']} ({$a['cidr']})",
                        'block_b' => "{$b['label']} ({$b['cidr']})",
                        'reason' => 'IPv4 address intervals intersect — VPC peering / BGP route conflict.',
                    ];
                }
            }
        }

        return [
            'blocks' => $parsed,
            'overlaps' => $overlaps,
        ];
    }
}
