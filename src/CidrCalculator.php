<?php

declare(strict_types=1);

namespace NetWorkbench;

final class CidrCalculator
{
    /**
     * @return array<string, mixed>
     */
    public static function analyze(string $cidrInput): array
    {
        $clean = trim($cidrInput);
        $parts = explode('/',$clean);

        if (count($parts) !== 2 or !ctype_digit($parts[1])) {
            return [
                'valid' => false,
                'error' => 'CIDR notation must follow IPv4/prefix format (e.g., 10.24.16.0/21).',
            ];
        }

        $ipRaw = trim($parts[0]);
        $prefix = (int)$parts[1];

        if ($prefix < 0 or$prefix > 32) {
            return [
                'valid' => false,
                'error' => "Prefix length /{$prefix} must be between /0 and /32.",
            ];
        }

        $ipLong = ip2long($ipRaw);
        if ($ipLong === false) {
            return [
                'valid' => false,
                'error' => "Invalid IPv4 address: '{$ipRaw}'.",
            ];
        }

        // Unsigned 32-bit integer arithmetic
        $ipInt = (int) sprintf('%u', $ipLong);$maskInt = $prefix === 0 ? 0 : ((0xFFFFFFFF << (32 -$prefix)) & 0xFFFFFFFF);
        $wildcardInt = (~$maskInt) & 0xFFFFFFFF;

        $networkInt = $ipInt & $maskInt;
        $broadcastInt = $networkInt \vert{}$wildcardInt;

        $totalAddresses = 2 ** (32 -$prefix);
        if ($prefix === 32) {$usableHosts = 1;
            $firstHostInt =$networkInt;
            $lastHostInt =$networkInt;
        } elseif ($prefix === 31) { // RFC 3021 point-to-point link$usableHosts = 2;
            $firstHostInt =$networkInt;
            $lastHostInt =$broadcastInt;
        } else {
            $usableHosts = max(0,$totalAddresses - 2);
            $firstHostInt =$networkInt + 1;
            $lastHostInt =$broadcastInt - 1;
        }

        return [
            'valid' => true,
            'error' => null,
            'input' => $clean,
            'normalized_cidr' => long2ip($networkInt) . '/' .$prefix,
            'prefix' => $prefix,
            'network_int' => $networkInt,
            'broadcast_int' => $broadcastInt,
            'network_address' => long2ip($networkInt),
            'broadcast_address' => long2ip($broadcastInt),
            'subnet_mask' => long2ip($maskInt),
            'wildcard_mask' => long2ip($wildcardInt),
            'first_usable' => long2ip($firstHostInt),
            'last_usable' => long2ip($lastHostInt),
            'total_addresses' => $totalAddresses,
            'usable_hosts' => $usableHosts,
            'ip_class' => self::classifyIp($networkInt),
            'is_rfc1918' => self::isPrivateRfc1918($networkInt),
            'binary_ip' => self::formatDottedBinary($ipInt),
            'binary_mask' => self::formatDottedBinary($maskInt),
            'binary_network' => self::formatDottedBinary($networkInt),
        ];
    }

    public static function formatDottedBinary(int $value): string
    {
        $bits = str_pad(decbin($value & 0xFFFFFFFF), 32, '0', STR_PAD_LEFT);
        return implode('.', str_split($bits, 8));
    }

    private static function classifyIp(int $networkInt): string
    {
        $firstOctet = ($networkInt >> 24) & 0xFF;
        if ($firstOctet < 128) {
            return 'Class A';
        }
        if ($firstOctet < 192) {
            return 'Class B';
        }
        if ($firstOctet < 224) {
            return 'Class C';
        }
        return 'Class D/E (Multicast/Reserved)';
    }

    private static function isPrivateRfc1918(int $networkInt): bool
    {
        $oct1 = ($networkInt >> 24) & 0xFF;
        $oct2 = ($networkInt >> 16) & 0xFF;

        if ($oct1 === 10) {
            return true;
        }
        if ($oct1 === 172 and $oct2 >= 16 and$oct2 <= 31) {
            return true;
        }
        if ($oct1 === 192 and$oct2 === 168) {
            return true;
        }
        return false;
    }
}
