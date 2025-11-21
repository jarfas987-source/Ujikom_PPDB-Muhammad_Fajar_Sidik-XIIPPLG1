<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EmailOtp extends Model
{
    protected $fillable = ['email', 'otp', 'expires_at'];
    
    protected $casts = [
        'expires_at' => 'datetime'
    ];
    
    public static function generateOtp($email)
    {
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        self::where('email', $email)->delete();
        
        return self::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(5)
        ]);
    }
    
    public static function verifyOtp($email, $otp)
    {
        $record = self::where('email', $email)
                     ->where('otp', $otp)
                     ->where('expires_at', '>', Carbon::now())
                     ->first();
        
        if ($record) {
            $record->delete();
            return true;
        }
        
        return false;
    }
}