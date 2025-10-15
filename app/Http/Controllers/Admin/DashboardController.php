<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Fund;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sliders' => Slider::count(),
            'products' => Product::count(),
            'funds' => Fund::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    }
}
