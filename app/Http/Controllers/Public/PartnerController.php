<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()
            ->approved()
            ->with('logo')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.partners.index', [
            'partners' => $partners,
        ]);
    }
}
