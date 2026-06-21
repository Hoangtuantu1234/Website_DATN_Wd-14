<?php

namespace App\View\Components;

use App\Models\Course;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CourseCard extends Component
{
    public function __construct(public Course $course) {}

    public function render(): View|Closure|string
    {
        return view('components.course-card');
    }
}
