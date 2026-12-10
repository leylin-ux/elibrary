<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset - E-Library</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:540px; background:#ffffff; border-radius:20px; overflow:hidden; border:1px solid #e2e8f0; box-shadow:0 10px 25px rgba(15,23,42,0.06);">
                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg, #1E3A8A 0%, #3730A3 100%); padding:28px 32px; text-align:center;">
                            <div style="font-size:22px; font-weight:800; color:#ffffff; letter-spacing:0.3px;">
                                E-Library Portal
                            </div>
                            <div style="font-size:12px; color:#bfdbfe; margin-top:4px;">
                                {{ $mailLocale === 'km' ? 'ប្រព័ន្ធស្តារ និងកំណត់ពាក្យសម្ងាត់ថ្មី' : 'Account Security & Password Recovery' }}
                            </div>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 12px; font-size:15px; font-weight:700; color:#0f172a;">
                                {{ $mailLocale === 'km' ? 'សួស្ដី ' : 'Hello ' }}{{ $user->name }},
                            </p>
                            <p style="margin:0 0 22px; font-size:14px; line-height:1.6; color:#475569;">
                                {{ $mailLocale === 'km'
                                    ? 'យើងទទួលបានសំណើសុំកំណត់ពាក្យសម្ងាត់ថ្មីសម្រាប់គណនីបណ្ណាល័យរបស់អ្នក។ សូមប្រើលេខកូដផ្ទៀងផ្ទាត់ ៦ ខ្ទង់ខាងក្រោម ឬចុចប៊ូតុងកំណត់ពាក្យសម្ងាត់ថ្មី៖'
                                    : 'We received a request to reset the password for your E-Library account. Use the 6-digit verification code below or click the button to set a new password:' }}
                            </p>

                            <!-- 6-Digit OTP Box -->
                            <div style="background:#eef2ff; border:1px dashed #6366f1; border-radius:14px; padding:18px; text-align:center; margin-bottom:24px;">
                                <div style="font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#4338ca; margin-bottom:6px;">
                                    {{ $mailLocale === 'km' ? 'លេខកូដផ្ទៀងផ្ទាត់ (OTP)' : 'Verification Code' }}
                                </div>
                                <div style="font-size:32px; font-weight:900; letter-spacing:8px; color:#1E3A8A; font-family:monospace;">
                                    {{ $otpCode }}
                                </div>
                                <div style="font-size:11px; color:#64748b; margin-top:6px;">
                                    {{ $mailLocale === 'km'
                                        ? "មានសុពលភាពរយៈពេល {$expiryMinutes} នាទី"
                                        : "Valid for {$expiryMinutes} minutes" }}
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div style="text-align:center; margin-bottom:24px;">
                                <a href="{{ $resetUrl }}" style="display:inline-block; background:#1E3A8A; color:#ffffff; text-decoration:none; font-size:14px; font-weight:700; padding:13px 28px; border-radius:12px;">
                                    {{ $mailLocale === 'km' ? 'កំណត់ពាក្យសម្ងាត់ថ្មី (Reset Password)' : 'Reset My Password' }}
                                </a>
                            </div>

                            <p style="margin:0; font-size:12px; line-height:1.6; color:#64748b; border-top:1px solid #f1f5f9; padding-top:16px;">
                                {{ $mailLocale === 'km'
                                    ? 'ប្រសិនបើអ្នកមិនបានស្នើសុំកំណត់ពាក្យសម្ងាត់ថ្មីទេ សូមមិនអើពើនឹងអ៊ីមែលនេះ។ គណនីរបស់អ្នកនៅតែមានសុវត្ថិភាពដដែល។'
                                    : 'If you did not request a password reset, you can safely ignore this email.' }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
