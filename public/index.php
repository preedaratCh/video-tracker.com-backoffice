<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Check for post_max_size exceeded before Laravel bootstrap
if (isset($_SERVER['REQUEST_METHOD']) && 
    in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH'])) {
    
    $contentLength = $_SERVER['CONTENT_LENGTH'] ?? 0;
    $postMaxSize = ini_get('post_max_size');
    
    // Parse post_max_size to bytes
    function parseSize($size) {
        if (empty($size)) return 0;
        $size = trim($size);
        $last = strtolower($size[strlen($size)-1]);
        $size = (int) $size;
        switch($last) {
            case 'g': $size *= 1024;
            case 'm': $size *= 1024;
            case 'k': $size *= 1024;
        }
        return $size;
    }
    
    // Format bytes to human readable
    function formatSize($bytes) {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
    
    $postMaxSizeBytes = parseSize($postMaxSize);
    $uploadMaxSize = ini_get('upload_max_filesize');
    
    // Check if content length exceeds post_max_size
    if ($contentLength > $postMaxSizeBytes || 
        (empty($_POST) && empty($_FILES) && $contentLength > 0)) {
        
        $contentLengthFormatted = formatSize($contentLength);
        $postMaxSizeFormatted = formatSize($postMaxSizeBytes);
        $uploadMaxSizeFormatted = formatSize(parseSize($uploadMaxSize));
        
        // Check if request expects JSON
        $isJson = (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
                  (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
                  (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');
        
        if ($isJson) {
            header('Content-Type: application/json');
            http_response_code(413);
            echo json_encode([
                'success' => false,
                'message' => 'ขนาดข้อมูลที่ส่งมีขนาดใหญ่เกินกว่าที่กำหนด',
                'details' => "ขนาดที่ส่งมา: {$contentLengthFormatted}, ขนาดสูงสุดที่อนุญาต: {$postMaxSizeFormatted}",
                'error_type' => 'post_too_large',
                'limits' => [
                    'post_max_size' => $postMaxSizeFormatted,
                    'upload_max_filesize' => $uploadMaxSizeFormatted,
                    'sent_size' => $contentLengthFormatted
                ]
            ]);
        } else {
            // Get referrer URL to redirect back
            $referrer = $_SERVER['HTTP_REFERER'] ?? '/';
            
            // Encode error message for URL
            $errorMessage = urlencode("ขนาดไฟล์หรือข้อมูลที่ส่งมีขนาดใหญ่เกินกว่าที่กำหนด (ขนาดที่ส่งมา: {$contentLengthFormatted}, ขนาดสูงสุดที่อนุญาต: {$postMaxSizeFormatted})");
            
            // Check if referrer already has query parameters
            $separator = (parse_url($referrer, PHP_URL_QUERY) == NULL) ? '?' : '&';
            
            // Redirect back to form with error message in URL
            header("Location: {$referrer}{$separator}upload_error={$errorMessage}&alert_type=error");
        }
        exit;
    }
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
