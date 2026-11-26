# NetMask — Stateless PHP 8 IPv4 CIDR, VLSM & Route Overlap Studio (`php-subnet-cidr-workbench`)

A zero-dependency, database-free **IPv4 CIDR Subnet Analyzer, VLSM Partitioner, and VPC Route Overlap Auditor** built with pure PHP 8.

## Core Engineering Features
- **32-Bit Unsigned IPv4 & Binary Bitmask Engine (`src/CidrCalculator.php`):** Computes network IDs, broadcast addresses, wildcard masks, RFC 1918 scope checks, RFC 3021 `/31` links, and dotted 32-bit binary masks.
- **Greedy Largest-First VLSM Partitioner (`src/VlsmAllocator.php`):** Automatically aligns and packs variable-length subnet tiers into any parent supernet CIDR without fragmentation.
- **VPC Route Collision Auditor & JSON API (`GET /api/cidr`):** Detects intersecting IPv4 intervals across multi-VPC routing manifests in stateless memory.

## Running Locally
```bash
php -S 127.0.0.1:8090 -t public
```
Open `http://127.0.0.1:8090` in your browser, or run the CLI test suite:
```bash
php tests/run_all.php
```
