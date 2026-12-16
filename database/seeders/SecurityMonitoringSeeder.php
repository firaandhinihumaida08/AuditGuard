<?php

namespace Database\Seeders;

use App\Models\MonitoringStatus;
use App\Models\SecurityEvent;
use Illuminate\Database\Seeder;

class SecurityMonitoringSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Network Traffic Monitoring',
            'Web Application Firewall (WAF)',
            'Endpoint Protection',
            'Log Analysis Engine',
        ];

        foreach ($services as $service) {
            MonitoringStatus::updateOrCreate(
                ['service_name' => $service],
                [
                    'status' => 'Active',
                    'last_scan_at' => now()->subMinute(),
                ]
            );
        }

        $events = [
            [
                'source_ip' => '182.253.34.12',
                'event_type' => 'SQL Injection Attempt',
                'severity' => 'High',
                'action_taken' => 'Blocked',
                'occurred_at' => now()->subMinutes(14),
            ],
            [
                'source_ip' => '192.168.1.45',
                'event_type' => 'Brute Force Attempt (SSH)',
                'severity' => 'Medium',
                'action_taken' => 'IP Throttled',
                'occurred_at' => now()->subMinutes(15),
            ],
            [
                'source_ip' => '182.253.34.12',
                'event_type' => 'XSS Payload Detected',
                'severity' => 'High',
                'action_taken' => 'Blocked',
                'occurred_at' => now()->subMinutes(18),
            ],
            [
                'source_ip' => '103.14.22.8',
                'event_type' => 'Port Scan Activity',
                'severity' => 'Low',
                'action_taken' => 'Logged',
                'occurred_at' => now()->subMinutes(21),
            ],
            [
                'source_ip' => '192.168.1.102',
                'event_type' => 'Unauthorized API Request',
                'severity' => 'Medium',
                'action_taken' => 'Access Denied',
                'occurred_at' => now()->subMinutes(25),
            ],
        ];

        foreach ($events as $event) {
            SecurityEvent::create($event);
        }
    }
}