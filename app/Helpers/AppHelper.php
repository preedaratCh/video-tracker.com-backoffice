<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class AppHelper
{
    /**
     * Get the current active menu based on the route
     */
    public static function getActiveMenu()
    {
        $currentRoute = Route::currentRouteName();

        $menuMap = [
            'dashboard' => 'dashboard',
            'users.index' => 'users',
            'users.create' => 'users',
            'users.edit' => 'users',
            'users.show' => 'users',
            'roles.index' => 'roles',
            'roles.create' => 'roles',
            'roles.edit' => 'roles',
            'roles.show' => 'roles',
        ];

        return $menuMap[$currentRoute] ?? '';
    }

    public static function getPostMaxSize()
    {
        return ini_get('post_max_size');
    }

    public static function getUploadMaxFilesize()
    {
        return ini_get('upload_max_filesize');
    }

    public static function getMaxExecutionTime()
    {
        return ini_get('max_execution_time');
    }

    public static function getMemoryLimit()
    {
        return ini_get('memory_limit');
    }

    /**
     * Parse size string (like "2M", "1G") to bytes
     */
    public static function parseSize($size)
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
    public static function formatSize($bytes)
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

    /**
     * Get server upload limits as formatted strings
     */
    public static function getUploadLimits()
    {
        return [
            'post_max_size' => [
                'value' => self::getPostMaxSize(),
                'bytes' => self::parseSize(self::getPostMaxSize()),
                'formatted' => self::formatSize(self::parseSize(self::getPostMaxSize()))
            ],
            'upload_max_filesize' => [
                'value' => self::getUploadMaxFilesize(),
                'bytes' => self::parseSize(self::getUploadMaxFilesize()),
                'formatted' => self::formatSize(self::parseSize(self::getUploadMaxFilesize()))
            ],
            'max_execution_time' => [
                'value' => self::getMaxExecutionTime(),
                'formatted' => self::getMaxExecutionTime() . ' seconds'
            ],
            'memory_limit' => [
                'value' => self::getMemoryLimit(),
                'bytes' => self::parseSize(self::getMemoryLimit()),
                'formatted' => self::formatSize(self::parseSize(self::getMemoryLimit()))
            ]
        ];
    }

    public static function getLimitUploadFileSize()
    {
        return ini_get('upload_max_filesize');
    }

    // ===========================================
    // Language Helper Functions
    // ===========================================

    /**
     * Get current language from session
     * 
     * @return string
     */
    public static function getCurrentLanguage(): string
    {
        return Session::get('locale', config('app.locale', 'th'));
    }

    /**
     * Get localized field value based on current language
     * 
     * @param object|array $model
     * @param string $fieldName (without _th or _en suffix)
     * @return string
     */
    public static function getLocalizedField($model, string $fieldName): string
    {
        $currentLang = self::getCurrentLanguage();
        $localizedFieldName = $fieldName . '_' . $currentLang;
        
        // Handle both object and array
        if (is_object($model)) {
            return $model->$localizedFieldName ?? $model->{$fieldName . '_th'} ?? '';
        } elseif (is_array($model)) {
            return $model[$localizedFieldName] ?? $model[$fieldName . '_th'] ?? '';
        }
        
        return '';
    }

    /**
     * Get name field based on current language (most common use case)
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedName($model): string
    {
        return self::getLocalizedField($model, 'name');
    }

    /**
     * Get title field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedTitle($model): string
    {
        return self::getLocalizedField($model, 'title');
    }

    /**
     * Get description field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedDescription($model): string
    {
        return self::getLocalizedField($model, 'description');
    }

    /**
     * Get first name field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedFirstName($model): string
    {
        return self::getLocalizedField($model, 'first_name');
    }

    /**
     * Get company name field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedCompanyName($model): string
    {
        return self::getLocalizedField($model, 'company_name');
    }

    /**
     * Get address field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedAddress($model): string
    {
        return self::getLocalizedField($model, 'address');
    }

    /**
     * Get label field based on current language
     * 
     * @param object|array $model
     * @return string
     */
    public static function getLocalizedLabel($model): string
    {
        return self::getLocalizedField($model, 'label');
    }

    /**
     * Check if current language is Thai
     * 
     * @return bool
     */
    public static function isThaiLanguage(): bool
    {
        return self::getCurrentLanguage() === 'th';
    }

    /**
     * Check if current language is English
     * 
     * @return bool
     */
    public static function isEnglishLanguage(): bool
    {
        return self::getCurrentLanguage() === 'en';
    }

    /**
     * Get opposite language
     * 
     * @return string
     */
    public static function getOppositeLanguage(): string
    {
        return self::getCurrentLanguage() === 'th' ? 'en' : 'th';
    }

    public static function getLocale()
    {
        return self::getCurrentLanguage();
    }

} 