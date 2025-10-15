<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\AboutSection;
use App\Models\Product;
use App\Models\Fund;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('is_active', true)->orderBy('order')->get();
        $about = AboutSection::first();
        $products = Product::where('is_active', true)->orderBy('order')->get();
        $funds = Fund::where('is_active', true)->orderBy('order')->get();
        
        return view('frontend.home', compact('sliders', 'about', 'products', 'funds'));
    }
}
