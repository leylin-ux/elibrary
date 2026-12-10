<?php

namespace App\Services;

use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetService
{
    public const EXPIRY_MINUTES = 15;

    /**
     * Generate a 6-digit OTP and URL token, persist hashed digests, and send the reset email.
     */
    public function sendResetCodeAndLink(User $user, string $locale = 'km'): void
    {
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $urlToken = Str::random(40);

        $digest = hash('sha256', $otp) . '|' . hash('sha256', $urlToken);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => $digest,
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', [
            'token' => $urlToken,
            'email' => $user->email,
        ]);

        Mail::to($user->email)->send(new PasswordResetCodeMail($user, $otp, $resetUrl, $locale));
    }

    /**
     * Verify either the 6-digit OTP code or URL token, then update the user's password.
     *
     * @return array{ok: bool, error_km?: string, error_en?: string}
     */
    public function verifyAndReset(
        User $user,
        string $newPassword,
        ?string $otp = null,
        ?string $urlToken = null
    ): array {
        $record = DB::table('password_reset_tokens')
            ->where('email', $user->email)
            ->first();

        if (! $record || empty($record->token)) {
            return [
                'ok' => false,
                'error_km' => 'មិនមានសំណើកំណត់ពាក្យសម្ងាត់ថ្មីទេ។ សូមស្នើសុំកូដទៅកាន់អ៊ីមែលជាមុនសិន។',
                'error_en' => 'No active password reset request found. Please request a verification code first.',
            ];
        }

        if ($record->created_at && Carbon::parse($record->created_at)->addMinutes(self::EXPIRY_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            return [
                'ok' => false,
                'error_km' => 'លេខកូដ ឬតំណភ្ជាប់បានផុតកំណត់ហើយ (លើសពី ១៥ នាទី)។ សូមស្នើសុំម្ដងទៀត។',
                'error_en' => 'The verification code or reset link has expired. Please request a new one.',
            ];
        }

        $parts = explode('|', $record->token, 2);
        $otpHash = $parts[0] ?? '';
        $urlTokenHash = $parts[1] ?? '';

        $validOtp = $otp !== null && trim($otp) !== '' && $otpHash !== ''
            && hash_equals($otpHash, hash('sha256', trim($otp)));

        $validToken = $urlToken !== null && trim($urlToken) !== '' && $urlTokenHash !== ''
            && hash_equals($urlTokenHash, hash('sha256', trim($urlToken)));

        if (! $validOtp && ! $validToken) {
            return [
                'ok' => false,
                'error_km' => 'លេខកូដផ្ទៀងផ្ទាត់ ៦ ខ្ទង់ ឬតំណភ្ជាប់មិនត្រឹមត្រូវទេ។ សូមពិនិត្យអ៊ីមែលរបស់អ្នកម្ដងទៀត។',
                'error_en' => 'Invalid verification code or reset link. Please check your email and try again.',
            ];
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return ['ok' => true];
    }
}
