<?php

namespace App\Services;

use App\Models\PageVisit;

class PageCounterService
{
    public function increment(string $page): int
    {
        $pageVisit = PageVisit::firstOrCreate(
            ['page' => $page],
            ['count' => 0]
        );
        
        $pageVisit->increment('count');
        
        return $pageVisit->count;
    }
    
    public function getCount(string $page): int
    {
        $pageVisit = PageVisit::where('page', $page)->first();
        
        return $pageVisit ? $pageVisit->count : 0;
    }
}