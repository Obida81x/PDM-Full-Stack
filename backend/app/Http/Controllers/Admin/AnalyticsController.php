<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Analytics;
use Illuminate\Http\Request;

/**
 * Dashboard analytics (7, 30 or 90 days).
 */
class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $range = (int) $request->query('range', 30);

        return response()->json(Analytics::report(in_array($range, [7, 30, 90], true) ? $range : 30));
    }
}
