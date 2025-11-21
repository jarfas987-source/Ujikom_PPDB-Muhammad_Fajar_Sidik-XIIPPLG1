<?php

namespace App\Http\Controllers;

use App\Models\EmailOtp;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Email tidak valid']);
        }

        $email = $request->email;
        
        if (Pengguna::where('email', $email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Email sudah terdaftar']);
        }

        return response()->json(['success' => true, 'message' => 'Email terverifikasi sistem']);
    }

    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Email tidak valid']);
        }

        $email = $request->email;
        
        if (Pengguna::where('email', $email)->exists()) {
            return response()->json(['success' => false, 'message' => 'Email sudah terdaftar']);
        }

        $otpRecord = EmailOtp::generateOtp($email);
        
        try {
            Mail::send('emails.otp', ['otp' => $otpRecord->otp], function ($message) use ($email) {
                $message->to($email)
                        ->subject('Kode Verifikasi OTP - PPDB SMK Bakti Nusantara 666');
            });
            
            return response()->json(['success' => true, 'message' => 'Kode OTP telah dikirim ke email Anda']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Data tidak valid']);
        }

        if (EmailOtp::verifyOtp($request->email, $request->otp)) {
            return response()->json(['success' => true, 'message' => 'OTP berhasil diverifikasi']);
        }

        return response()->json(['success' => false, 'message' => 'Kode OTP salah atau sudah kadaluarsa']);
    }
}