<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In — Health Care Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-teal-50/40 to-sky-50 flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-600 to-sky-600 text-white flex items-center justify-center shadow-sm">
                <x-medical-logo class="w-6 h-6" />
            </div>
            <div>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Health Care Center</h1>
                <p class="text-xs text-slate-500">Multi-Speciality Medical Centre · Chennai, Tamil Nadu</p>
            </div>
        </div>

        <h2 class="text-lg font-semibold text-slate-800 mb-1">Welcome back</h2>
        <p class="text-sm text-slate-500 mb-6">Sign in to access the OPD Queue, Consultations & Billing.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email', 'admin@arogyacare.in') }}" required autofocus
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none transition">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                <input id="password" name="password" type="password" value="password" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 outline-none transition">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold py-2.5 text-sm shadow-sm transition focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100">
            <p class="text-xs font-medium text-slate-500 uppercase tracking-wider mb-2.5">Demo Accounts (Password: <code class="text-teal-700 bg-teal-50 px-1.5 py-0.5 rounded">password</code>)</p>
            <div class="grid grid-cols-1 gap-1.5 text-xs text-slate-600">
                <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                    <span>Admin / Manager</span>
                    <span class="font-mono text-slate-700">admin@arogyacare.in</span>
                </div>
                <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                    <span>Front Desk / Reception</span>
                    <span class="font-mono text-slate-700">reception@arogyacare.in</span>
                </div>
                <div class="flex justify-between bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                    <span>Doctor (Gen. Med)</span>
                    <span class="font-mono text-slate-700">karthikeyan@arogyacare.in</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
