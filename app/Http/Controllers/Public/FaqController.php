<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Faq::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->pluck('category')
            ->unique()
            ->values();

        $query = Faq::query()->published();

        if ($request->filled('kategori')) {
            $query->where('category', $request->string('kategori')->toString());
        }

        return view('public.faq.index', [
            'faqs' => $query->get(),
            'categories' => $categories,
        ]);
    }
}
