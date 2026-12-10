<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ app()->getLocale() === 'km' ? 'កំណត់ពាក្យសម្ងាត់ថ្មី' : 'Reset Password' }} - E-Library</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#0f172a] via-[#1e293b] to-[#1E3A8A] flex items-center justify-center p-4 font-sans text-slate-900">
    <div class="w-full max-w-md bg-white rounded-3xl p-7 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-[#1E3A8A] border border-indigo-100 flex items-center justify-center mx-auto mb-3">
                <x-icon name="lock" class="w-7 h-7" />
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">
                {{ app()->getLocale() === 'km' ? 'កំណត់ពាក្យសម្ងាត់ថ្មី' : 'Set New Password' }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                {{ $email }}
            </p>
        </div>

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('New Password') }} *
                </label>
                <input type="password" name="password" required minlength="6" placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#1E3A8A] focus:ring-4 focus:ring-blue-500/15 outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    {{ __('Confirm New Password') }} *
                </label>
                <input type="password" name="password_confirmation" required minlength="6" placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:border-[#1E3A8A] focus:ring-4 focus:ring-blue-500/15 outline-none">
            </div>

            <button type="submit"
                    class="w-full py-3 px-4 rounded-xl text-white font-bold text-sm bg-[#1E3A8A] hover:bg-blue-900 shadow-lg shadow-blue-950/25 transition-all">
                {{ app()->getLocale() === 'km' ? 'រក្សាទុកពាក្យសម្ងាត់ថ្មី' : 'Save New Password' }}
            </button>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                &larr; {{ app()->getLocale() === 'km' ? 'ត្រឡប់ទៅចូលប្រព័ន្ធវិញ' : 'Back to Sign In' }}
            </a>
        </div>
    </div>
</body>
</html>
