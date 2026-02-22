<?php

namespace App\Services;

use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class GoogleAnalyticsService
{
    public function __construct()
    {
        // Analytics service with Google Analytics integration
    }

    /**
     * Base64 URL encode (JWT standard)
     */
    private function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Get access token for Google Analytics API
     */
    private function getAccessToken()
    {
        try {
            $credentialsPath = config('app.google_service_account_json', 'credentials/google-analytics.json');
            
            // If path is relative, make it relative to storage path
            if ($credentialsPath && !str_starts_with($credentialsPath, '/')) {
                $credentialsPath = storage_path('app/' . $credentialsPath);
            }
            
            if (!$credentialsPath || !file_exists($credentialsPath)) {
                Log::warning('Google Service Account JSON file not found at: ' . $credentialsPath);
                return null;
            }

            $serviceAccount = json_decode(file_get_contents($credentialsPath), true);
            
            if (!$serviceAccount) {
                Log::error('Invalid service account JSON file');
                return null;
            }

            // Create JWT assertion
            $header = $this->base64url_encode(json_encode(['typ' => 'JWT', 'alg' => 'RS256']));
            $now = time();
            
            $payload = $this->base64url_encode(json_encode([
                'iss' => $serviceAccount['client_email'],
                'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
                'aud' => 'https://oauth2.googleapis.com/token',
                'exp' => $now + 3600,
                'iat' => $now
            ]));

            // Sign with private key
            $signature = '';
            openssl_sign($header . '.' . $payload, $signature, $serviceAccount['private_key'], 'sha256WithRSAEncryption');
            $signature = $this->base64url_encode($signature);

            $jwt = $header . '.' . $payload . '.' . $signature;

            // Exchange JWT for access token
            $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['access_token'] ?? null;
            }

            Log::error('Failed to get access token: ' . $response->body());
            return null;

        } catch (Exception $e) {
            Log::error('Error getting access token: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch data from Google Analytics using GA4 Data API
     */
    private function fetchFromGoogleAnalytics($type = 'realtime')
    {
        try {
            $accessToken = $this->getAccessToken();
            
            if (!$accessToken) {
                Log::warning('Could not get access token for Google Analytics');
                return null;
            }

            // Get Property ID from config
            $propertyId = config('app.google_analytics_property_id');
            
            if (!$propertyId) {
                Log::warning('Google Analytics Property ID not configured');
                return null;
            }

            return $this->getAnalyticsData($accessToken, $propertyId, $type);
            
        } catch (Exception $e) {
            Log::error("Failed to fetch from Google Analytics: " . $e->getMessage());
            return null;
        }
    }


    /**
     * Get analytics data from Google Analytics Data API (GA4)
     */
    private function getAnalyticsData($accessToken, $propertyId, $type)
    {
        try {
            $endpoint = "https://analyticsdata.googleapis.com/v1beta/properties/{$propertyId}:runReport";
            
            $requestBody = [];

            switch ($type) {
                case 'realtime':
                    // For realtime, use different endpoint
                    return $this->getRealtimeData($accessToken, $propertyId);
                    
                case 'today':
                    $requestBody = [
                        'dateRanges' => [['startDate' => 'today', 'endDate' => 'today']],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
                    
                case 'yesterday':
                    $requestBody = [
                        'dateRanges' => [['startDate' => 'yesterday', 'endDate' => 'yesterday']],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
                    
                case 'this_month':
                    $requestBody = [
                        'dateRanges' => [['startDate' => date('Y-m-01'), 'endDate' => 'today']],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
                    
                case 'last_month':
                    $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                    $lastMonthEnd = date('Y-m-t', strtotime('last day of last month'));
                    $requestBody = [
                        'dateRanges' => [['startDate' => $lastMonthStart, 'endDate' => $lastMonthEnd]],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
                    
                case 'this_year':
                    $requestBody = [
                        'dateRanges' => [['startDate' => date('Y-01-01'), 'endDate' => 'today']],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
                    
                case 'last_year':
                    $lastYear = date('Y') - 1;
                    $requestBody = [
                        'dateRanges' => [['startDate' => $lastYear . '-01-01', 'endDate' => $lastYear . '-12-31']],
                        'metrics' => [['name' => 'screenPageViews']]
                    ];
                    break;
            }

            $response = Http::withToken($accessToken)
                ->post($endpoint, $requestBody);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['rows'][0]['metricValues'][0]['value'])) {
                    return (int) $data['rows'][0]['metricValues'][0]['value'];
                }
            }

            Log::warning("GA4 API Response: " . $response->body());
            return null;
        } catch (Exception $e) {
            Log::error("Error getting analytics data for {$type}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Get realtime data using GA4 Realtime API
     */
    private function getRealtimeData($accessToken, $propertyId)
    {
        try {
            $endpoint = "https://analyticsdata.googleapis.com/v1beta/properties/{$propertyId}:runRealtimeReport";
            
            $requestBody = [
                'metrics' => [['name' => 'activeUsers']]
            ];

            $response = Http::withToken($accessToken)
                ->post($endpoint, $requestBody);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['rows'][0]['metricValues'][0]['value'])) {
                    return (int) $data['rows'][0]['metricValues'][0]['value'];
                }
            }

            Log::warning("GA4 Realtime API Response: " . $response->body());
            return null;
        } catch (Exception $e) {
            Log::error('Error getting realtime data: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get realtime active users from Google Analytics
     */
    public function getRealtimeUsers()
    {
        try {
            $cacheKey = 'ga_realtime_users';
            
            return Cache::remember($cacheKey, 30, function () {
                // Try to get real data from Google Analytics
                $realData = $this->fetchFromGoogleAnalytics('realtime');
                
                if ($realData !== null) {
                    return $realData;
                }
                
                // No fallback - return 0 if no real data
                return 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get realtime users: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get today's page views
     */
    public function getTodayPageViews()
    {
        try {
            $cacheKey = 'ga_today_pageviews';
            
            return Cache::remember($cacheKey, 300, function () {
                // Try to get real data from Google Analytics
                $realData = $this->fetchFromGoogleAnalytics('today');
                
                if ($realData !== null) {
                    return $realData;
                }
                
                // No fallback - return 0 if no real data
                return 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get today page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get yesterday's page views
     */
    public function getYesterdayPageViews()
    {
        try {
            $cacheKey = 'ga_yesterday_pageviews';
            
            return Cache::remember($cacheKey, 1800, function () {
                $realData = $this->fetchFromGoogleAnalytics('yesterday');
                return $realData !== null ? $realData : 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get yesterday page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get this month's page views
     */
    public function getThisMonthPageViews()
    {
        try {
            $cacheKey = 'ga_this_month_pageviews';
            
            return Cache::remember($cacheKey, 1800, function () {
                $realData = $this->fetchFromGoogleAnalytics('this_month');
                return $realData !== null ? $realData : 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get this month page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get last month's page views
     */
    public function getLastMonthPageViews()
    {
        try {
            $cacheKey = 'ga_last_month_pageviews';
            
            return Cache::remember($cacheKey, 3600, function () {
                $realData = $this->fetchFromGoogleAnalytics('last_month');
                return $realData !== null ? $realData : 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get last month page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get this year's page views
     */
    public function getThisYearPageViews()
    {
        try {
            $cacheKey = 'ga_this_year_pageviews';
            
            return Cache::remember($cacheKey, 3600, function () {
                $realData = $this->fetchFromGoogleAnalytics('this_year');
                return $realData !== null ? $realData : 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get this year page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get last year's page views
     */
    public function getLastYearPageViews()
    {
        try {
            $cacheKey = 'ga_last_year_pageviews';
            
            return Cache::remember($cacheKey, 7200, function () {
                $realData = $this->fetchFromGoogleAnalytics('last_year');
                return $realData !== null ? $realData : 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get last year page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get total page views (last 30 days)
     */
    public function getTotalPageViews()
    {
        try {
            $cacheKey = 'ga_total_pageviews';
            
            return Cache::remember($cacheKey, 1800, function () {
                // Try to get real data from Google Analytics
                $realData = $this->fetchFromGoogleAnalytics('month');
                
                if ($realData !== null) {
                    return $realData;
                }
                
                // No fallback - return 0 if no real data
                return 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get total page views: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get unique users (last 30 days)
     */
    public function getUniqueUsers()
    {
        try {
            $cacheKey = 'ga_unique_users';
            
            return Cache::remember($cacheKey, 1800, function () {
                // Try to get real data from Google Analytics
                $realData = $this->fetchFromGoogleAnalytics('users');
                
                if ($realData !== null) {
                    return $realData;
                }
                
                // No fallback - return 0 if no real data
                return 0;
            });
        } catch (Exception $e) {
            Log::error('Failed to get unique users: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get analytics summary data
     */
    public function getAnalyticsSummary()
    {
        return [
            'realtime_users' => $this->getRealtimeUsers(),
            'today_pageviews' => $this->getTodayPageViews(),
            'yesterday_pageviews' => $this->getYesterdayPageViews(),
            'this_month_pageviews' => $this->getThisMonthPageViews(),
            'last_month_pageviews' => $this->getLastMonthPageViews(),
            'this_year_pageviews' => $this->getThisYearPageViews(),
            'last_year_pageviews' => $this->getLastYearPageViews(),
            'total_users' => $this->getUniqueUsers(),
            'last_updated' => Carbon::now()->toISOString(),
        ];
    }
}
