<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPostSize
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check only for POST, PUT, PATCH requests with files or large data
        if (!$request->isMethod('POST') && !$request->isMethod('PUT') && !$request->isMethod('PATCH')) {
            return $next($request);
        }

        // Get server limits
        $postMaxSize = $this->parseSize(ini_get('post_max_size'));
        $uploadMaxFilesize = $this->parseSize(ini_get('upload_max_filesize'));
        $contentLength = $request->server('CONTENT_LENGTH');

        // Check if content length exceeds post_max_size
        if ($contentLength && $contentLength > $postMaxSize) {
            return $this->createErrorResponse($request, 'post_max_size', $postMaxSize, $uploadMaxFilesize);
        }

        // Check if POST and FILES are empty but content length exists (classic sign of exceeded post_max_size)
        if (empty($_POST) && empty($_FILES) && $contentLength > 0) {
            return $this->createErrorResponse($request, 'post_max_size_exceeded', $postMaxSize, $uploadMaxFilesize);
        }

        // Check individual file sizes against upload_max_filesize
        if ($request->hasFile('files')) {
            $files = is_array($request->file('files')) ? $request->file('files') : [$request->file('files')];
            
            foreach ($files as $file) {
                if ($file && $file->getSize() > $uploadMaxFilesize) {
                    return $this->createErrorResponse($request, 'upload_max_filesize', $postMaxSize, $uploadMaxFilesize, $file->getClientOriginalName());
                }
            }
        }

        // Check other file fields
        foreach ($request->allFiles() as $key => $fileOrFiles) {
            if ($key === 'files') continue; // Already checked above
            
            $files = is_array($fileOrFiles) ? $fileOrFiles : [$fileOrFiles];
            foreach ($files as $file) {
                if ($file && $file->getSize() > $uploadMaxFilesize) {
                    return $this->createErrorResponse($request, 'upload_max_filesize', $postMaxSize, $uploadMaxFilesize, $file->getClientOriginalName());
                }
            }
        }

        return $next($request);
    }

    /**
     * Create appropriate error response based on request type
     */
    private function createErrorResponse($request, $errorType, $postMaxSize, $uploadMaxFilesize, $fileName = null)
    {
        $postMaxSizeFormatted = $this->formatSize($postMaxSize);
        $uploadMaxFilesizeFormatted = $this->formatSize($uploadMaxFilesize);

        // Create message based on error type
        switch ($errorType) {
            case 'post_max_size':
            case 'post_max_size_exceeded':
                $message = "ขนาดข้อมูลที่ส่งมีขนาดใหญ่เกินกว่าที่กำหนด";
                $details = "ขนาดสูงสุดที่อนุญาต: {$postMaxSizeFormatted}";
                break;
            
            case 'upload_max_filesize':
                $fileText = $fileName ? "ไฟล์ \"{$fileName}\"" : "ไฟล์ที่เลือก";
                $message = "{$fileText} มีขนาดใหญ่เกินกว่าที่อนุญาต";
                $details = "ขนาดไฟล์สูงสุดที่อนุญาต: {$uploadMaxFilesizeFormatted}";
                break;
            
            default:
                $message = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
                $details = "ขนาดสูงสุดที่อนุญาต - POST: {$postMaxSizeFormatted}, ไฟล์: {$uploadMaxFilesizeFormatted}";
        }

        // Return JSON response for AJAX requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'details' => $details,
                'error_type' => $errorType,
                'limits' => [
                    'post_max_size' => $postMaxSizeFormatted,
                    'upload_max_filesize' => $uploadMaxFilesizeFormatted
                ]
            ], 413);
        }

        // Return redirect for web requests
        return back()
            ->withInput($request->except(['_token', 'files']))
            ->with('error', "{$message} ({$details})")
            ->with('alert_type', 'error');
    }

    /**
     * Parse size string (like "2M", "1G") to bytes
     */
    private function parseSize($size)
    {
        if (empty($size)) return 0;
        
        $size = trim($size);
        $last = strtolower($size[strlen($size)-1]);
        $size = (int) $size;
        
        switch($last) {
            case 'g':
                $size *= 1024;
            case 'm':
                $size *= 1024;
            case 'k':
                $size *= 1024;
        }
        
        return $size;
    }

    /**
     * Format bytes to human readable size
     */
    private function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 1) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }
}
