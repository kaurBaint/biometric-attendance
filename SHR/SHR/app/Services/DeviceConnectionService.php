<?php

namespace App\Services;

use Rats\Zkteco\Lib\ZKTeco;
use Illuminate\Support\Facades\Log;

class DeviceConnectionService
{
    /**
     * Resolve domain or IP to IP address
     * Domain को IP में convert करता है, अगर already IP है तो वही return करता है
     */
    public static function resolveToIp($address)
    {
        // If it's already a valid IP, return it
        if (filter_var($address, FILTER_VALIDATE_IP)) {
            return $address;
        }

        // Try to resolve domain/subdomain to IP
        $ip = gethostbyname($address);
        
        // If resolution failed, gethostbyname returns the original string
        if ($ip === $address) {
            Log::warning("Domain resolution failed for: {$address}");
            return null;
        }
        
        // Verify the resolved IP is valid
        if (filter_var($ip, FILTER_VALIDATE_IP)) {
            return $ip;
        }

        return null;
    }

    /**
     * Check if address is valid (IP or Domain)
     */
    public static function isValidAddress($address)
    {
        // Check if it's a valid IP
        if (filter_var($address, FILTER_VALIDATE_IP)) {
            return true;
        }

        // Check if it's a valid domain/subdomain format
        // Basic domain validation: alphanumeric, dots, hyphens
        if (preg_match('/^([a-zA-Z0-9]([a-zA-Z0-9\-]{0,61}[a-zA-Z0-9])?\.)+[a-zA-Z]{2,}$/', $address)) {
            return true;
        }

        // Also check for IP-like patterns that might be domains
        // This is a fallback for edge cases
        return false;
    }

    /**
     * Create ZKTeco connection with domain/IP support
     * Domain को automatically resolve करके IP से connect करता है
     */
    public static function createConnection($address, $port = 4370, $timeout = 10)
    {
        // Resolve domain to IP if needed
        $ip = self::resolveToIp($address);
        
        if (!$ip) {
            Log::error("Could not resolve address to IP: {$address}");
            return null;
        }

        try {
            $zk = new ZKTeco($ip, $port);
            
            // Set connection timeout if supported by library
            // Note: ZKTeco library may not support timeout directly
            // You might need to modify the library or use socket directly
            
            return $zk;
        } catch (\Exception $e) {
            Log::error("Failed to create ZKTeco connection: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Connect to device with retry logic
     */
    public static function connectWithRetry($address, $port = 4370, $maxRetries = 3, $retryDelay = 2)
    {
        $ip = self::resolveToIp($address);
        
        if (!$ip) {
            return [
                'success' => false,
                'error' => "Could not resolve address: {$address}",
                'zk' => null
            ];
        }

        $zk = new ZKTeco($ip, $port);
        
        for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
            try {
                if ($zk->connect()) {
                    return [
                        'success' => true,
                        'error' => null,
                        'zk' => $zk,
                        'resolved_ip' => $ip,
                        'original_address' => $address
                    ];
                }
                
                if ($attempt < $maxRetries) {
                    sleep($retryDelay);
                }
            } catch (\Exception $e) {
                Log::warning("Connection attempt {$attempt} failed for {$address}: " . $e->getMessage());
                if ($attempt < $maxRetries) {
                    sleep($retryDelay);
                }
            }
        }

        return [
            'success' => false,
            'error' => "Failed to connect after {$maxRetries} attempts",
            'zk' => null,
            'resolved_ip' => $ip,
            'original_address' => $address
        ];
    }

    /**
     * Test connection to device
     */
    public static function testConnection($address, $port = 4370)
    {
        $result = self::connectWithRetry($address, $port, 1);
        
        if ($result['success'] && $result['zk']) {
            try {
                $result['zk']->disconnect();
            } catch (\Exception $e) {
                // Ignore disconnect errors
            }
        }
        
        return $result;
    }
}

