<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Throwable;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = collect();
        $databaseError = null;

        try {
            $courses = Course::query()
                ->published()
                ->with('instructor:id,name')
                ->withCount('lessons')
                ->orderBy('id')
                ->get();
        } catch (Throwable $exception) {
            Log::error('Failed to load courses for homepage.', [
                'message' => $exception->getMessage(),
            ]);
            $databaseError = 'Courses are temporarily unavailable. Please ensure the database is running and migrated.';
        }

        return view('home', [
            'courses' => $courses,
            'databaseError' => $databaseError,
        ]);
    }
}
