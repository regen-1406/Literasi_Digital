<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'TalentFlow' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #1e40af 0%, #7c3aed 50%, #0f766e 100%);
        }
    </style>
</head>
<body class="antialiased bg-gray-50 min-h-screen">

    <div class="min-h-screen flex">

        {{-- Sisi Kiri — Ilustrasi --}}
        <div class="hidden lg:flex lg:w-1/2 gradient-bg flex-col justify-between p-12 relative overflow-hidden">

            {{-- Dekorasi blur --}}
            <div class="absolute top-20 right-20 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 left-10 w-80 h-80 bg-white opacity-5 rounded-full blur-3xl"></div>

            {{-- Logo --}}
            <div class="flex items-center gap-2 relative z-10">
                <div class="w-9 h-9 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-sm">TF</span>
                </div>
                <span class="text-white font-bold text-lg">TalentFlow</span>
            </div>

            {{-- Konten Tengah --}}
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur text-white text-xs font-medium px-3 py-1.5 rounded-full mb-6">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full"></span>
                    142,000+ jobs available
                </div>
                <h2 class="text-4xl font-black text-white leading-tight mb-4">
                    Your Next Career<br>Move Starts Here
                </h2>
                <p class="text-blue-100 text-sm leading-relaxed max-w-sm">
                    Connect with top companies, get matched with roles that fit your skills, and take control of your career journey.
                </p>

                {{-- Stats --}}
                <div class="grid grid-cols-3 gap-4 mt-10">
                    @foreach([['124K+', 'Active Users'], ['8.4K+', 'Open Jobs'], ['76%', 'Success Rate']] as [$num, $label])
                        <div class="bg-white/10 backdrop-blur rounded-2xl p-4 text-center">
                            <p class="text-white font-black text-xl">{{ $num }}</p>
                            <p class="text-blue-200 text-xs mt-0.5">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Testimonial --}}
            <div class="bg-white/10 backdrop-blur rounded-2xl p-5 relative z-10">
                <p class="text-white text-sm leading-relaxed mb-3">
                    "TalentFlow helped me land my dream job at a top tech company in just 3 weeks. The match score feature is incredibly accurate!"
                </p>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                        <span class="text-white text-xs font-bold">SJ</span>
                    </div>
                    <div>
                        <p class="text-white text-xs font-semibold">Sarah Jenkins</p>
                        <p class="text-blue-200 text-xs">Senior Frontend Engineer</p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sisi Kanan — Form --}}
        <div class="flex-1 flex flex-col justify-center items-center px-6 py-12">

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex items-center gap-2 mb-8">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white text-sm font-bold">TF</span>
                </div>
                <span class="text-lg font-bold text-gray-900">TalentFlow</span>
            </div>

            <div class="w-full max-w-md">
                {{ $slot }}
            </div>

            <p class="mt-8 text-xs text-gray-400 text-center">
                © 2024 TalentFlow. All rights reserved.
            </p>

        </div>

    </div>

    <script>lucide.createIcons();</script>
</body>
</html>