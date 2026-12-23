<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\OrganizationPeriod;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $data = OrganizationPeriod::publicData(
            $request->filled('periode') ? $request->string('periode')->toString() : null
        );

        return view('public.organization.index', $data);
    }
}
