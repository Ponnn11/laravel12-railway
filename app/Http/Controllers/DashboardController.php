<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News; // Sesuaikan dengan model Anda

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik
        $totalNews = News::count();
        $draftNews = News::where('status', 'draft')->count();
        $publishedNews = News::where('status', 'published')->count();
        
        return view('your-view', compact('totalNews', 'draftNews', 'publishedNews'));
    }
    
    // Atau buat method khusus untuk statistik
    public function getSidebarStats()
    {
        return [
            'totalNews' => News::count(),
            'draftNews' => News::where('status', 'draft')->count(),
            'publishedNews' => News::where('status', 'published')->count()
        ];
    }
}