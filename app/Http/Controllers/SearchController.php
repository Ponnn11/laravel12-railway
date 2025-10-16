<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SearchController extends Controller
{
     public function search(Request $request)
    {
        $searchQuery = $request->get('q');
        
        if (!$searchQuery || trim($searchQuery) === '') {
            return redirect()->route('all.news')->with('info', 'Masukkan kata kunci pencarian');
        }

        $searchQuery = trim($searchQuery);

        // Debug: Log the search query
        \Log::info('Search query: ' . $searchQuery);

        $news = News::with('category')
            ->where('status', 'published')
            ->where(function($q) use ($searchQuery) {
                $q->where('title', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('content', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('excerpt', 'LIKE', "%{$searchQuery}%")
                  ->orWhereHas('category', function($categoryQuery) use ($searchQuery) {
                      $categoryQuery->where('name', 'LIKE', "%{$searchQuery}%");
                  });
            })
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        // Debug: Log the results
        \Log::info('Search results count: ' . $news->count());
        \Log::info('Search total: ' . $news->total());

        $totalNewsCount = News::where('status', 'published')->count();

        return view('search', compact('news', 'searchQuery', 'totalNewsCount'));
    }

    public function advancedSearch(Request $request)
    {
        $searchQuery = $request->get('q');
        $category = $request->get('category');
        $date_from = $request->get('date_from');
        $date_to = $request->get('date_to');
        $sort = $request->get('sort', 'newest');

        $news = News::with('category')
            ->where('status', 'published');

        // Keyword search
        if ($searchQuery && trim($searchQuery) !== '') {
            $searchQuery = trim($searchQuery);
            $news->where(function($q) use ($searchQuery) {
                $q->where('title', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('content', 'LIKE', "%{$searchQuery}%")
                  ->orWhere('excerpt', 'LIKE', "%{$searchQuery}%")
                  ->orWhereHas('category', function($categoryQuery) use ($searchQuery) {
                      $categoryQuery->where('name', 'LIKE', "%{$searchQuery}%");
                  });
            });
        }

        // Category filter
        if ($category) {
            $news->whereHas('category', function($q) use ($category) {
                $q->where('slug', $category);
            });
        }

        // Date range filter
        if ($date_from) {
            $news->whereDate('published_at', '>=', $date_from);
        }

        if ($date_to) {
            $news->whereDate('published_at', '<=', $date_to);
        }

        // Sorting
        switch ($sort) {
            case 'oldest':
                $news->orderBy('published_at', 'asc');
                break;
            case 'popular':
                $news->orderBy('views', 'desc');
                break;
            case 'relevance':
                // Basic relevance scoring based on keyword matches
                if ($searchQuery) {
                    $news->orderByRaw("
                        (CASE 
                            WHEN title LIKE ? THEN 3
                            WHEN excerpt LIKE ? THEN 2
                            WHEN content LIKE ? THEN 1
                            ELSE 0
                        END) DESC
                    ", ["%{$searchQuery}%", "%{$searchQuery}%", "%{$searchQuery}%"]);
                }
                $news->orderBy('published_at', 'desc');
                break;
            default:
                $news->orderBy('published_at', 'desc');
                break;
        }

        $news = $news->paginate(12);
        $categories = NewsCategory::all();
        
        $totalNewsCount = News::where('status', 'published')->count();

        return view('search-advanced', compact(
            'news', 
            'searchQuery', 
            'categories', 
            'category', 
            'date_from', 
            'date_to', 
            'sort',
            'totalNewsCount'
        ));
    }

    /**
     * Helper function to highlight text - digunakan di view
     */
    public static function highlightText($text, $searchTerm)
    {
        if (!$searchTerm || !$text) {
            return $text;
        }

        $words = preg_split('/\s+/', $searchTerm);
        $highlighted = $text;

        foreach ($words as $word) {
            $word = trim($word);
            if (strlen($word) > 2) {
                $pattern = '/(' . preg_quote($word, '/') . ')/i';
                $highlighted = preg_replace($pattern, '<span class="highlight">$1</span>', $highlighted);
            }
        }

        return $highlighted;
    }
}
