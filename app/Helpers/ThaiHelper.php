<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Str;

class ThaiHelper
{
    /**
     * Format date in Thai
     */
    public static function formatThaiDate($date, $format = 'd/m/Y')
    {
        if (!$date) {
            return 'ไม่ระบุ';
        }
        
        $carbon = Carbon::parse($date);
        return $carbon->format($format);
    }

    /**
     * Format date with Thai month names
     */
    public static function formatThaiDateFull($date, $format = 'd/m/Y')
    {
        if (!$date) {
            return 'ไม่ระบุ';
        }
        
        $carbon = Carbon::parse($date);
        $thaiMonths = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'
        ];
        
        $day = $carbon->day;
        $month = $thaiMonths[$carbon->month];
        $year = $carbon->year + 543; // Convert to Buddhist era
    
        // Map common format patterns to their Thai date formats
        $formatMap = [
            'd/m/Y' => "{$day}/{$month}/{$year}",
            'd M Y' => "{$day} {$month} {$year}",
            'Y M d' => "{$year} {$month} {$day}"
        ];

        return $formatMap[$format] ?? "{$day} {$month} {$year}"; // Default to d M Y format if unknown
    }

    /**
     * Format time ago in Thai
     */
    public static function timeAgoThai($date)
    {
        if (!$date) {
            return 'ไม่ระบุ';
        }
        
        $carbon = Carbon::parse($date);
        $now = Carbon::now();
        $diff = $carbon->diffInSeconds($now);
        
        if ($diff < 60) {
            return 'เมื่อสักครู่';
        } elseif ($diff < 3600) {
            $minutes = floor($diff / 60);
            return "{$minutes} นาทีที่แล้ว";
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return "{$hours} ชั่วโมงที่แล้ว";
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return "{$days} วันที่แล้ว";
        } else {
            return self::formatThaiDate($date);
        }
    }

    /**
     * Sanitize Thai text
     */
    public static function sanitizeThaiText($text)
    {
        if (!$text) {
            return '';
        }
        
        // Remove HTML tags but preserve Thai characters
        $text = strip_tags($text);
        
        // Trim whitespace
        $text = trim($text);
        
        // Convert special characters
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        
        return $text;
    }

    /**
     * Validate Thai phone number
     */
    public static function validateThaiPhone($phone)
    {
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Check if it's a valid Thai phone number
        if (preg_match('/^0[689]\d{8}$/', $phone)) {
            return true;
        }
        
        return false;
    }

    /**
     * Format Thai phone number
     */
    public static function formatThaiPhone($phone)
    {
        // Remove all non-digit characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (strlen($phone) === 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6);
        }
        
        return $phone;
    }

    /**
     * Convert number to Thai words
     */
    public static function numberToThaiWords($number)
    {
        $thaiWords = [
            0 => 'ศูนย์', 1 => 'หนึ่ง', 2 => 'สอง', 3 => 'สาม', 4 => 'สี่',
            5 => 'ห้า', 6 => 'หก', 7 => 'เจ็ด', 8 => 'แปด', 9 => 'เก้า',
            10 => 'สิบ', 20 => 'ยี่สิบ', 30 => 'สามสิบ', 40 => 'สี่สิบ',
            50 => 'ห้าสิบ', 60 => 'หกสิบ', 70 => 'เจ็ดสิบ', 80 => 'แปดสิบ', 90 => 'เก้าสิบ'
        ];
        
        if ($number === 0) {
            return $thaiWords[0];
        }
        
        if ($number < 10) {
            return $thaiWords[$number];
        }
        
        if ($number < 100) {
            $tens = floor($number / 10) * 10;
            $ones = $number % 10;
            
            if ($ones === 0) {
                return $thaiWords[$tens];
            } elseif ($ones === 1) {
                return $thaiWords[$tens] . 'เอ็ด';
            } else {
                return $thaiWords[$tens] . $thaiWords[$ones];
            }
        }
        
        return (string) $number; // For numbers >= 100, return as string
    }

    /**
     * Check if string contains Thai characters
     */
    public static function containsThai($text)
    {
        return preg_match('/[\x{0E00}-\x{0E7F}]/u', $text);
    }

    /**
     * Get Thai character count
     */
    public static function thaiCharCount($text)
    {
        return mb_strlen($text, 'UTF-8');
    }

    /**
     * Truncate Thai text
     */
    public static function truncateThai($text, $length = 100, $suffix = '...')
    {
        if (mb_strlen($text, 'UTF-8') <= $length) {
            return $text;
        }
        
        return mb_substr($text, 0, $length, 'UTF-8') . $suffix;
    }
} 