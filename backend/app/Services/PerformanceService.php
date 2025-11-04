<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class PerformanceService
{
    public static function logResponseTime($startTime, $endpoint)
    {
        $responseTime = (microtime(true) - $startTime) * 1000; // Convert to milliseconds
        
        Log::info("Performance: {$endpoint} took {$responseTime}ms");
        
        // Track average response times
        $key = "avg_response_time_{$endpoint}";
        $currentAvg = Cache::get($key, 0);
        $count = Cache::get("{$key}_count", 0);
        
        $newAvg = (($currentAvg * $count) + $responseTime) / ($count + 1);
        
        Cache::put($key, $newAvg, 3600); // Store for 1 hour
        Cache::put("{$key}_count", $count + 1, 3600);
        
        return $responseTime;
    }

    public static function getPerformanceStats()
    {
        $endpoints = ['diagnosis_index', 'diagnosis_predict', 'history'];
        $stats = [];
        
        foreach ($endpoints as $endpoint) {
            $key = "avg_response_time_{$endpoint}";
            $stats[$endpoint] = [
                'avg_response_time' => round(Cache::get($key, 0), 2),
                'requests_count' => Cache::get("{$key}_count", 0)
            ];
        }
        
        return $stats;
    }
}