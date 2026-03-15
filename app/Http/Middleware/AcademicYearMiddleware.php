<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\AcademicYear;
use Symfony\Component\HttpFoundation\Response;

class AcademicYearMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $currentYear = AcademicYear::where('is_current', true)->first();

        if (!$currentYear) {
            if ($request->is('admin/*')) {
                session()->flash('warning', 'কোনো একাডেমিক বর্ষ সক্রিয় নেই। সেটিংস থেকে একটি একাডেমিক বর্ষ সেট করুন।');
            }
        }

        view()->share('currentAcademicYear', $currentYear);
        $request->merge(['academic_year_id' => $currentYear?->id]);

        return $next($request);
    }
}
