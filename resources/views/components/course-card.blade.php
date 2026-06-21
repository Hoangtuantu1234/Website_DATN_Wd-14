@php
    $price = $course->sale_price ?? $course->price;
    $originalPrice = $course->sale_price ? $course->price : null;
    $levelLabels = ['beginner' => 'Cơ bản', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
    $gradients = [
        'from-indigo-500 to-purple-600',
        'from-emerald-500 to-teal-600',
        'from-orange-500 to-red-500',
        'from-blue-500 to-cyan-500',
        'from-pink-500 to-rose-500',
    ];
    $gradient = $gradients[$course->id % count($gradients)];
@endphp

<a href="{{ route('courses.show', $course) }}" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-xl hover:border-indigo-200 transition-all duration-300 flex flex-col">
    <div class="aspect-video bg-gradient-to-br {{ $gradient }} relative overflow-hidden">
        @if($course->thumbnail)
            <img src="{{ asset('storage/'.$course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
        @else
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="w-16 h-16 text-white/30" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824 2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
            </div>
        @endif
        @if($course->is_featured)
            <span class="absolute top-3 left-3 bg-amber-400 text-amber-900 text-xs font-bold px-2 py-1 rounded-full">Nổi bật</span>
        @endif
        <span class="absolute top-3 right-3 bg-black/50 text-white text-xs px-2 py-1 rounded-full backdrop-blur-sm">
            {{ $levelLabels[$course->level] ?? $course->level }}
        </span>
    </div>

    <div class="p-5 flex flex-col flex-1">
        @if($course->category)
            <span class="text-xs font-medium text-indigo-600 mb-2">{{ $course->category->name }}</span>
        @endif
        <h3 class="font-semibold text-slate-900 group-hover:text-indigo-600 transition line-clamp-2 mb-2">{{ $course->title }}</h3>
        <p class="text-sm text-slate-500 mb-3">{{ $course->instructor?->name }}</p>

        <div class="flex items-center gap-1 mb-4">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-4 h-4 {{ $i <= round($course->rating_avg) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
            @endfor
            <span class="text-sm text-slate-500 ml-1">({{ $course->rating_count }})</span>
        </div>

        <div class="mt-auto flex items-center justify-between">
            <div>
                @if($price == 0)
                    <span class="text-lg font-bold text-emerald-600">Miễn phí</span>
                @else
                    <span class="text-lg font-bold text-indigo-600">{{ number_format($price, 0, ',', '.') }}đ</span>
                    @if($originalPrice)
                        <span class="text-sm text-slate-400 line-through ml-1">{{ number_format($originalPrice, 0, ',', '.') }}đ</span>
                    @endif
                @endif
            </div>
            <span class="text-xs text-slate-400">{{ $course->enrollment_count }} học viên</span>
        </div>
    </div>
</a>
