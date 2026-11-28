<?php

namespace App\Http\Controllers;

use App\Support\SliderBuilder;

/**
 * Public: the ready-to-render hero slider (settings + final slides list).
 */
class SliderController extends Controller
{
    public function __invoke()
    {
        return response()->json(SliderBuilder::build());
    }
}
