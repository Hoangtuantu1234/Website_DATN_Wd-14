<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduPlatform - Học trực tuyến')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-xl text-indigo-600">
                    <span class="w-9 h-9 bg-indigo-600 text-white rounded-lg flex items-center justify-center text-sm">EP</span>
                    EduPlatform
                </a>

                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                    <a href="{{ route('home') }}#courses" class="hover:text-indigo-600 transition">Khóa học</a>
                    <a href="{{ route('home') }}#categories" class="hover:text-indigo-600 transition">Danh mục</a>
                    <a href="{{ route('home') }}#paths" class="hover:text-indigo-600 transition">Lộ trình</a>
                    <a href="{{ route('home') }}#faq" class="hover:text-indigo-600 transition">FAQ</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ auth()->user()->dashboardUrl() }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition hidden sm:inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/></svg>
                            Dashboard
                        </a>
                        <span class="hidden sm:inline text-sm text-slate-600">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-slate-600 hover:text-red-600 transition">Đăng xuất</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-indigo-600 transition px-3 py-2">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition shadow-sm">Đăng ký</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-sm py-3 px-4 text-center">
            {{ session('success') }}
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 font-bold text-xl text-white mb-4">
                        <span class="w-9 h-9 bg-indigo-500 text-white rounded-lg flex items-center justify-center text-sm">EP</span>
                        EduPlatform
                    </div>
                    <p class="text-sm leading-relaxed max-w-md">Nền tảng học trực tuyến giúp bạn phát triển kỹ năng với hàng trăm khóa học chất lượng từ các giảng viên hàng đầu.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Liên kết</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}#courses" class="hover:text-white transition">Khóa học</a></li>
                        <li><a href="{{ route('home') }}#faq" class="hover:text-white transition">Câu hỏi thường gặp</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Đăng ký</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Hỗ trợ</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: support@eduplatform.vn</li>
                        <li>Hotline: 1900 xxxx</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 mt-8 pt-8 text-sm text-center">
                &copy; {{ date('Y') }} EduPlatform. Đồ án tốt nghiệp.
            </div>
        </div>
    </footer>
</body>
</html>
