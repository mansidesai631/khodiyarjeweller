@extends('layouts.app')

@section('title', 'Khodiyar Jewellers')

@section('content')
<div id="site-main" class="site-main">
    <div id="main-content" class="main-content">
        <div id="primary" class="content-area">
            <div id="content" class="site-content" role="main">

                <!-- Hero Slider Section -->
                <section class="hero-slider">
                    <div class="slider-container">
                        <div class="slider">
                            @foreach (range(1, 6) as $index)
                                <div class="slide">
                                    <img loading="lazy" src="{{ asset('images/product/full-' . $index . '.1.jpeg') }}" alt="Slide {{ $index }}">
                                </div>
                            @endforeach
                        </div>
                        <div class="slider-dots"></div>
                    </div>
                </section>

                <!-- Our Collection Section -->
                <section id="our-collection" class="section section-padding m-b-70 our-collection-section">
                    <div class="section-container text-center">
                        <h2 class="section-title">Grab Your Favorite Jewellery!</h2>
                        <p class="section-subtitle">Elegance in every piece. Discover our finest collections.</p>
                        <div class="collection-grid">
                            @foreach (range(1, 10) as $i)
                                <div class="collection-card">
                                    <img loading="lazy" src="{{ asset('images/product/' . $i . '.jpeg') }}" alt="Jewellery {{ $i }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- About Us Section -->
                <section id="about-us" class="about-section py-5">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <img loading="lazy" src="{{ asset('images/about-us.jpg') }}" alt="About Khodiyar Jewellers" class="img-fluid rounded shadow">
                            </div>
                            <div class="col-md-6">

                                <h2 class="section-title mb-3">About Khodiyar Jewellers</h2>
                                <p class="section-subtitle mb-4">
                                    The story of Khodiyar Jewellers began in 2016 with the idea of entering the retail segment by Shaileshbhai Kakadiya & Jentibhai Kakadiya. Khodiyar Jewellers is a daughter company of Khodiyar Silver (Aai Aval Silver), a family business with over 30 years of experience in the jewellery industry.
                                    <p>Our legacy was not created overnight — it was forged slowly, piece by piece, through honesty in purity, precision in design, and a deep-rooted commitment to our community. Customers didn’t just come to us for gold; they came for guidance, trust, and tradition.</p>
                                    <p>Over the years, Khodiyar Jewellers has become more than a brand — it’s a part of people’s lives, their memories, and their celebrations. From the first bridal set to a baby’s first gold chain, we’ve been there for every emotion, every occasion.</p>
                                </p>

                                <h4 class="section-title mb-3" >Vision</h4>
                                <p>
                                    To be the most trusted brand name in the gold jewellery industry, known for timeless craftsmanship,
                                    uncompromising purity, ethical practices, and an enduring connection with generations of customers
                                    through elegance, tradition, and affordable luxury.
                                </p>

                                <h4 class="section-title mb-3" >Mission</h4>
                                <p>
                                    Our mission is to deliver ethically crafted, high-quality gold jewellery that beautifully blends
                                    timeless tradition with modern elegance. We are committed to building enduring trust through
                                    transparent pricing, heartfelt service, and a deep respect for cultural integrity.
                                </p>

                                <h4 class="section-title mb-3" >What Makes Us Different (Our USP)</h4>
                                <ul class="list-unstyled about-highlights">
                                    <li><i class="fas fa-gem me-2 text-gold"></i><strong>Trust:</strong> Known for honesty and BIS-certified purity (HUID).</li>
                                    <li><i class="fas fa-gem me-2 text-gold"></i><strong>Design:</strong> Perfect blend of traditional and trending styles.</li>
                                    <li><i class="fas fa-gem me-2 text-gold"></i><strong>Personal Touch:</strong> We guide customers like family — not just sales.</li>
                                    <li><i class="fas fa-gem me-2 text-gold"></i><strong>Transparency:</strong> No hidden charges or surprises — only satisfaction.</li>
                                    <li><i class="fas fa-gem me-2 text-gold"></i><strong>After-Sales Service:</strong> Instant or 24-hour repairing services.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Testimonials Section -->
                <section id="testimonials" class="testimonials-section py-5 text-center">
                    <div class="container">
                        <h2 class="section-title mb-3">What Our Customers Say</h2>
                        <p class="section-subtitle mb-5">Real reviews from our happy customers</p>
                        <div class="row justify-content-center">
                            @php
                                $testimonials = [
                                    ['text' => '“Khodiyar Jewellers provides the finest designs. I bought a necklace and received so many compliments!”', 'name' => 'Priya Mehta'],
                                    ['text' => '“Great craftsmanship and excellent customer service. Highly recommend for bridal jewelry!”', 'name' => 'Rakesh Solanki'],
                                    ['text' => '“I was amazed by the collection. They even customized a bangle set for me perfectly.”', 'name' => 'Sneha Patel'],
                                ];
                            @endphp
                            @foreach ($testimonials as $testimonial)
                                <div class="col-md-4 mb-4">
                                    <div class="testimonial-box p-4 shadow rounded bg-white">
                                        <div class="mb-3">
                                            <i class="fas fa-quote-left fa-2x text-primary"></i>
                                        </div>
                                        <p class="testimonial-text">{{ $testimonial['text'] }}</p>
                                        <h6 class="mt-3 fw-bold">– {{ $testimonial['name'] }}</h6>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- Contact Section -->
                @include('partials.contact-form')

            </div>
        </div>
    </div>
</div>
@endsection
