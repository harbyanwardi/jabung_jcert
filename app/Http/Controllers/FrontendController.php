<?php

namespace App\Http\Controllers;

use App\Models\AccreditedSchool;
use App\Models\ExamLevel;
use App\Models\ExamLocation;
use App\Models\ExamQuestionForm;
use App\Models\Faq;
use App\Models\News;
use App\Models\Page;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function home()
    {
        $latestNews = News::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.home', compact('latestNews'));
    }

    public function news()
    {
        $news = News::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            })
            ->latest()
            ->paginate(6);

        return view('frontend.news.index', compact('news'));
    }

    public function newsShow($locale, $slug)
    {
        $news = News::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.news.show', compact('news'));
    }

    public function faqs()
    {
        $faqs = Faq::where('is_active', true)->get();

        return view('frontend.faqs', compact('faqs'));
    }

    public function schools()
    {
        $schools = AccreditedSchool::where('is_active', true)->get();

        return view('frontend.schools', compact('schools'));
    }

    public function locations($locale)
    {
        $locations = ExamLocation::where('is_active', true)
            ->with(['rooms' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        return view('frontend.locations', compact('locations'));
    }

    public function page($locale, $slug)
    {
        // Special handling for features page
        if ($slug === 'features') {
            $examLevels = ExamLevel::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
            
            $examQuestionForms = ExamQuestionForm::where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            // Load exam sections grouped by level
            $examSections = ExamLevel::where('is_active', true)
                ->with(['sections' => function ($query) {
                    $query->where('is_active', true)->orderBy('sort_order');
                }])
                ->orderBy('sort_order')
                ->get();

            return view('frontend.features', compact('examLevels', 'examQuestionForms', 'examSections'));
        }

        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.page', compact('page'));
    }
}
