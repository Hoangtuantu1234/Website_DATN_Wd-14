@extends('layouts.app')

@section('title', 'EduPlatform - Học trực tuyến mọi lúc mọi nơi')

@section('content')
{{-- Hero --}}
<section class="relative bg-gradient-to-br from-indigo-700 via-indigo-600 to-purple-700 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-300 rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-3xl">
            <span class="inline-block bg-white/20 backdrop-blur-sm text-sm font-medium px-4 py-1.5 rounded-full mb-6">
                🎓 {{ $stats['courses'] }}+ khóa học · {{ $stats['instructors'] }}+ giảng viên
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                {{ $banner['title'] ?? 'Học mọi lúc, mọi nơi' }}
            </h1>
            <p class="text-lg sm:text-xl text-indigo-100 mb-8 leading-relaxed">
                {{ $banner['subtitle'] ?? 'Khám phá hàng trăm khóa học chất lượng cao từ các chuyên gia hàng đầu' }}
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="#courses" class="bg-white text-indigo-700 font-semibold px-6 py-3 rounded-xl hover:bg-indigo-50 transition shadow-lg">
                    Khám phá khóa học
                </a>
                @guest
                    <a href="{{ route('register') }}" class="border-2 border-white/50 text-white font-semibold px-6 py-3 rounded-xl hover:bg-white/10 transition">
                        Đăng ký miễn phí
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div>
                <div class="text-3xl font-bold text-indigo-600">{{ $stats['courses'] }}+</div>
                <div class="text-sm text-slate-500 mt-1">Khóa học</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600">{{ $stats['students'] }}+</div>
                <div class="text-sm text-slate-500 mt-1">Học viên</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600">{{ $stats['instructors'] }}+</div>
                <div class="text-sm text-slate-500 mt-1">Giảng viên</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-indigo-600">{{ $categories->count() }}+</div>
                <div class="text-sm text-slate-500 mt-1">Danh mục</div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Courses --}}
@if($featuredCourses->isNotEmpty())
<section class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Khóa học nổi bật</h2>
            <p class="text-slate-500">Được nhiều học viên lựa chọn nhất</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredCourses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Categories --}}
<section id="categories" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Danh mục khóa học</h2>
            <p class="text-slate-500">Tìm chủ đề bạn quan tâm</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('home', ['category' => $category->id]) }}#courses"
                   class="group p-6 bg-slate-50 rounded-2xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50 transition text-center">
                    <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:bg-indigo-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="font-semibold text-slate-900 group-hover:text-indigo-600 transition">{{ $category->name }}</h3>
                    <p class="text-sm text-slate-500 mt-1">{{ $category->courses_count }} khóa học</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- All Courses with Search & Filter --}}
<section id="courses" class="py-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Tất cả khóa học</h2>
            <p class="text-slate-500">Tìm kiếm và lọc khóa học phù hợp với bạn</p>
        </div>

        <form method="GET" action="{{ route('home') }}#courses" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 mb-8 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="lg:col-span-2">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Tìm theo tên khóa học, giảng viên..."
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm">
                </div>
                <select name="category" class="px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm bg-white">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="level" class="px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm bg-white">
                    <option value="">Tất cả trình độ</option>
                    <option value="beginner" @selected(request('level') == 'beginner')>Cơ bản</option>
                    <option value="intermediate" @selected(request('level') == 'intermediate')>Trung cấp</option>
                    <option value="advanced" @selected(request('level') == 'advanced')>Nâng cao</option>
                </select>
                <select name="sort" class="px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none text-sm bg-white">
                    <option value="newest" @selected(request('sort', 'newest') == 'newest')>Mới nhất</option>
                    <option value="rating" @selected(request('sort') == 'rating')>Đánh giá cao</option>
                    <option value="popular" @selected(request('sort') == 'popular')>Phổ biến</option>
                    <option value="price_asc" @selected(request('sort') == 'price_asc')>Giá thấp → cao</option>
                    <option value="price_desc" @selected(request('sort') == 'price_desc')>Giá cao → thấp</option>
                </select>
            </div>
            <div class="flex gap-3 mt-4">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-indigo-700 transition">
                    Tìm kiếm
                </button>
                <a href="{{ route('home') }}#courses" class="px-6 py-2.5 rounded-xl text-sm font-medium text-slate-600 border border-slate-300 hover:bg-slate-50 transition">
                    Xóa bộ lọc
                </a>
            </div>
        </form>

        @if($courses->isEmpty())
            <div class="text-center py-16 text-slate-500">
                <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-lg font-medium">Không tìm thấy khóa học phù hợp</p>
                <p class="text-sm mt-1">Thử thay đổi từ khóa hoặc bộ lọc</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($courses as $course)
                    <x-course-card :course="$course" />
                @endforeach
            </div>
            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</section>

{{-- Learning Paths --}}
@if($learningPaths->isNotEmpty())
<section id="paths" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Lộ trình học tập</h2>
            <p class="text-slate-500">Học theo trình tự để thành thạo kỹ năng</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($learningPaths as $path)
                <div class="p-6 bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-100">
                    <span class="text-xs font-medium text-indigo-600 bg-indigo-100 px-2 py-1 rounded-full">{{ $path->path_courses_count }} khóa học</span>
                    <h3 class="text-xl font-bold text-slate-900 mt-3 mb-2">{{ $path->title }}</h3>
                    <p class="text-sm text-slate-600 line-clamp-2">{{ $path->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAQ --}}
@if($faqs->isNotEmpty())
<section id="faq" class="py-16 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-slate-900 mb-3">Câu hỏi thường gặp</h2>
        </div>
        <div class="space-y-4">
            @foreach($faqs as $faq)
                <details class="bg-white rounded-xl border border-slate-200 group">
                    <summary class="px-6 py-4 cursor-pointer font-medium text-slate-900 flex items-center justify-between list-none">
                        {{ $faq->question }}
                        <svg class="w-5 h-5 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <div class="px-6 pb-4 text-slate-600 text-sm leading-relaxed">{{ $faq->answer }}</div>
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
@guest
<section class="py-16 bg-indigo-600 text-white">
    <div class="max-w-3xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Sẵn sàng bắt đầu hành trình học tập?</h2>
        <p class="text-indigo-100 mb-8">Đăng ký miễn phí và truy cập ngay các bài học thử</p>
        <a href="{{ route('register') }}" class="inline-block bg-white text-indigo-700 font-semibold px-8 py-3 rounded-xl hover:bg-indigo-50 transition shadow-lg">
            Đăng ký ngay
        </a>
    </div>
</section>
@endguest
@endsection
