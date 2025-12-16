<?php

namespace App\Helpers;

class FormatHelper
{
    /**
     * Format waktu dari menit ke string yang readable
     */
    public static function formatWaitTime($minutes): string
    {
        if ($minutes <= 0) {
            return 'Segera dipanggil';
        }
        
        if ($minutes < 60) {
            return $minutes . ' menit';
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($remainingMinutes == 0) {
            return $hours . ' jam';
        }
        
        return $hours . ' jam ' . $remainingMinutes . ' menit';
    }
    
    /**
     * Format currency Indonesia
     */
    public static function formatCurrency($amount): string
    {
        if (is_null($amount)) {
            return 'GRATIS';
        }
        
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
    
    /**
     * Format nomor telepon
     */
    public static function formatPhoneNumber($phone): string
    {
        if (empty($phone)) {
            return '';
        }
        
        // Remove non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Format: 0812-3456-7890
        if (strlen($phone) == 12) {
            return substr($phone, 0, 4) . '-' . substr($phone, 4, 4) . '-' . substr($phone, 8, 4);
        }
        
        // Format: 081-2345-6789
        if (strlen($phone) == 11) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . '-' . substr($phone, 7, 4);
        }
        
        // Format: 0812345678
        if (strlen($phone) == 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6, 4);
        }
        
        return $phone;
    }
    
    /**
     * Generate barcode data
     */
    public static function generateBarcodeData($text): string
    {
        // Simple barcode representation
        // In production, use a barcode library like milon/barcode
        return "*$text*";
    }
    
    /**
     * Format tanggal Indonesia
     */
    public static function formatDateIndo($date, $withTime = false): string
    {
        if (!$date) {
            return '';
        }
        
        if (is_string($date)) {
            $date = new \DateTime($date);
        }
        
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $dayName = $days[$date->format('w')];
        $day = $date->format('d');
        $month = $months[$date->format('n')];
        $year = $date->format('Y');
        
        $formatted = "$dayName, $day $month $year";
        
        if ($withTime) {
            $time = $date->format('H:i:s');
            $formatted .= " pukul $time";
        }
        
        return $formatted;
    }
}