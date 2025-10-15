@extends('layouts.frontend')

@section('content')

<section class="hero-slider">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            @forelse($sliders as $slider)
            <div class="swiper-slide">
                <div class="relative h-[500px] md:h-[600px]">
                    <img src="{{ asset('uploads/sliders/' . $slider->image) }}" alt="{{ $slider->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                            <div class="text-white max-w-2xl">
                                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">{{ $slider->title }}</h1>
                                @if($slider->description)
                                    <p class="text-lg md:text-xl mb-6">{{ $slider->description }}</p>
                                @endif
                                @if($slider->button_text && $slider->button_link)
                                    <a href="{{ $slider->button_link }}" class="btn-primary inline-block">
                                        {{ $slider->button_text }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="swiper-slide">
                <div class="relative h-[500px] md:h-[600px] bg-gradient-to-r from-blue-600 to-blue-800">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center">
                        <div class="text-white max-w-2xl">
                            <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4">Welcome to PFI Mega Life</h1>
                            <p class="text-lg md:text-xl mb-6">Your trusted partner in life insurance and financial planning</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-pagination"></div>
    </div>
</section>

@if($about)
<section id="about" class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            @if($about->image)
            <div class="order-2 lg:order-1">
                <img src="{{ asset('uploads/about/' . $about->image) }}" alt="{{ $about->title }}" class="rounded-lg shadow-xl w-full">
            </div>
            @endif
            <div class="order-1 lg:order-2">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">{{ $about->title }}</h2>
                <div class="text-gray-600 text-lg leading-relaxed mb-6">
                    {!! nl2br(e($about->content)) !!}
                </div>
                @if($about->button_text && $about->button_link)
                    <a href="{{ $about->button_link }}" class="btn-primary inline-block">
                        {{ $about->button_text }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<section id="products" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Products</h2>
            <p class="text-lg text-gray-600">Comprehensive insurance solutions tailored to your needs</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
            <div class="product-card bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                    <div class="mb-2">
                        <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-100 rounded-full">
                            {{ $product->category }}
                        </span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $product->name }}</h3>
                    @if($product->description)
                        <p class="text-gray-600 mb-4">{{ Str::limit($product->description, 100) }}</p>
                    @endif
                    @if($product->link)
                        <a href="{{ $product->link }}" class="text-blue-600 hover:text-blue-800 font-semibold inline-flex items-center">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No products available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section id="funds" class="py-16 md:py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Unit Performance</h2>
            <p class="text-lg text-gray-600">Track the performance of our investment funds</p>
        </div>

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold">Fund Name</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold">Code</th>
                            <th scope="col" class="px-6 py-4 text-left text-sm font-semibold">Type</th>
                            <th scope="col" class="px-6 py-4 text-right text-sm font-semibold">NAV/Unit</th>
                            <th scope="col" class="px-6 py-4 text-right text-sm font-semibold">Total Unit</th>
                            <th scope="col" class="px-6 py-4 text-right text-sm font-semibold">AUM</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($funds as $fund)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $fund->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $fund->code }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $fund->type }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                {{ $fund->currency }} {{ number_format($fund->nav_unit, 4) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-500">
                                {{ number_format($fund->total_unit) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900">
                                {{ $fund->currency }} {{ number_format($fund->aum, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                No fund data available at the moment.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-16 md:py-24 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">Get in Touch</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">Have questions about our products? Our team is ready to help you find the right insurance solution.</p>
        <a href="#" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Contact Us
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const swiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });
</script>
@endpush
