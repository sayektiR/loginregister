<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class UserService
{
    /**
     * Generate username from name initials and birth date
     * Format: 2 letter initials + birth date (DDMMYYYY)
     * Example: "John Doe" born "1995-05-15" becomes "JD15051995"
     */
    public static function generateUsername(string $name, string $birthDate): string
    {
        // Get first 2 characters of each word in name
        $words = explode(' ', trim($name));
        $initials = '';
        
        foreach ($words as $word) {
            if (strlen($word) > 0) {
                $initials .= strtoupper(substr($word, 0, 1));
                if (strlen($initials) >= 2) break;
            }
        }
        
        // Ensure we have at least 2 characters
        $initials = str_pad($initials, 2, 'X');
        $initials = substr($initials, 0, 2);
        
        // Format birth date as DDMMYYYY
        $date = Carbon::parse($birthDate);
        $formattedDate = $date->format('dmY');
        
        $baseUsername = $initials . $formattedDate;
        
        // Check if username already exists and add suffix if needed
        $username = $baseUsername;
        $counter = 1;
        
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }
        
        return $username;
    }
    
    /**
     * Validate username format
     */
    public static function isValidUsernameFormat(string $username): bool
    {
        // Username should be at least 10 characters (2 initials + 8 date digits)
        return strlen($username) >= 10 && preg_match('/^[A-Z]{2}\d{8}/', $username);
    }
}