@extends('frontnd.layout.app')

@section('content')
    <!-- ================= Hero  SECTION ================= -->

    <section class="hero-section" role="region" aria-label="Hero Section – AI Driven Performance Marketing">

        <!-- Decorative Shapes (Hidden from Screen Readers) -->
        <div class="decorative-shape shape-1" aria-hidden="true"></div>
        <div class="decorative-shape shape-2" aria-hidden="true"></div>
        <div class="feature-badge badge-2" aria-label="AI Powered Marketing Results">

        </div>

        <!-- Hero Content -->
        <!-- Hero Section -->
        <div class="container-fluid p-0">

            <div id="mainBannerCarousel" class="carousel slide" data-bs-ride="carousel">

                <!-- Indicators -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="0"
                        class="active"></button>
                    <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#mainBannerCarousel" data-bs-slide-to="2"></button>
                </div>

                <!-- Slides -->
                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <img src="{{ asset('assets/images/banner/hero_banner1.png') }}" class="d-block w-100 banner-img"
                            alt="Banner 1">
                    </div>

                    <div class="carousel-item">
                        <img src="{{ asset('assets/images/banner/hero_banner2.jpeg') }}" class="d-block w-100 banner-img"
                            alt="Banner 2">
                    </div>

                    <div class="carousel-item">
                        <img src="{{ asset('assets/images/banner/hero_banner1.png') }}" class="d-block w-100 banner-img"
                            alt="Banner 3">
                    </div>

                </div>

                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#mainBannerCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#mainBannerCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>
        </div>

        </div>

        </div>

        </div>
        <style>
            .theme-btn {
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .arrow-circle {
                position: absolute;
                left: 15px;
                /* adjust as needed */
            }

            .btn-text {
                width: 100%;
                text-align: center;
            }
        </style>
        <!-- CTA -->
        <div class="cta-wrapper">
            <a href="#banner_form" class="theme-btn" aria-label="Claim Your Free Marketing Strategy"
                title="Get a Free AI Powered Marketing Strategy">
                <div class="arrow-circle" aria-hidden="true">
                    <div class="arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
                <span class="btn-text text-center">Claim Your Free Strategy</span>
            </a>
        </div>

        <!-- <div class="banner-video">
              <video src="assets/images/banner-video.mp4" autoplay muted loop playsinline></video>
            </div> -->


        <!-- <img src="https://www.ezrankings.com/assets/images/human.png" alt="" class="human">
            <img src="https://www.ezrankings.com/assets/images/bgg.jpg" alt="" class="bggg"> -->
    </section>


    <!-- ================= Performance Statistics SECTION ================= -->

    <section class="stats-section" role="region" aria-label="Business Performance Statistics – AI Marketing">
        <div class="stats-container">
            <div class="stats-grid">

                <!-- Stat Card 1 -->
                <div class="stat-card ani-heading" aria-label="Boosting Revenue: 2X to 6X – Proven growth results"
                    data-aos="fade-up" data-aos-duration="1000">
                    <div class="icon-wrapper" aria-hidden="true">
                        <!-- Revenue Growth - Trending Up Arrow -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                            <path
                                d="M384 160c-17.7 0-32-14.3-32-32s14.3-32 32-32H544c17.7 0 32 14.3 32 32V288c0 17.7-14.3 32-32 32s-32-14.3-32-32V205.3L342.6 374.6c-12.5 12.5-32.8 12.5-45.3 0L192 269.3 54.6 406.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l160-160c12.5-12.5 32.8-12.5 45.3 0L320 306.7 466.7 160H384z" />
                        </svg>
                    </div>
                    <div class="stat-label">Boosting Revenue</div>
                    <div class="stat-value">2X to 6X</div>
                    <div class="stat-subtitle">Proven growth results</div>
                    <div class="decorative-circle" aria-hidden="true"></div>
                </div>

                <!-- Stat Card 2 -->
                <div class="stat-card ani-heading" aria-label="Improved Leads: 3X to 8X – Quality lead generation"
                    data-aos="fade-up" data-aos-duration="1000">
                    <div class="icon-wrapper" aria-hidden="true">
                        <!-- Leads - Target/Bullseye -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path
                                d="M448 256A192 192 0 1 0 64 256a192 192 0 1 0 384 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm256 80a80 80 0 1 0 0-160 80 80 0 1 0 0 160zm0-224a144 144 0 1 1 0 288 144 144 0 1 1 0-288zM224 256a32 32 0 1 1 64 0 32 32 0 1 1 -64 0z" />
                        </svg>
                    </div>
                    <div class="stat-label">Improved Leads</div>
                    <div class="stat-value">3X to 8X</div>
                    <div class="stat-subtitle">Quality lead generation</div>
                    <div class="decorative-circle" aria-hidden="true"></div>
                </div>

                <!-- Stat Card 3 -->
                <div class="stat-card ani-heading" aria-label="Social Media Engagement: 4X to 8X – Enhanced audience reach"
                    data-aos="fade-up" data-aos-duration="1000">
                    <div class="icon-wrapper" aria-hidden="true">
                        <!-- Social Media - Share Network -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                            <path
                                d="M352 224H305.5c-45 0-81.5 36.5-81.5 81.5c0 22.3 10.3 34.3 19.2 40.5c6.8 4.7 12.8 12 12.8 20.3c0 9.8-8 17.8-17.8 17.8h-2.5c-2.4 0-4.8-.4-7.1-1.4C210.8 374.8 128 333.4 128 240c0-79.5 64.5-144 144-144h80V34.7C352 15.5 367.5 0 386.7 0c8.6 0 16.8 3.2 23.2 8.9L548.1 133.3c7.6 6.8 11.9 16.5 11.9 26.7s-4.3 19.9-11.9 26.7l-139 125.1c-5.9 5.3-13.5 8.2-21.4 8.2H384c-17.7 0-32-14.3-32-32V224zM80 96c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16H400c8.8 0 16-7.2 16-16V384c0-17.7 14.3-32 32-32s32 14.3 32 32v48c0 44.2-35.8 80-80 80H80c-44.2 0-80-35.8-80-80V112C0 67.8 35.8 32 80 32h48c17.7 0 32 14.3 32 32s-14.3 32-32 32H80z" />
                        </svg>
                    </div>
                    <div class="stat-label">Social Media Engagement</div>
                    <div class="stat-value">4X to 8X</div>
                    <div class="stat-subtitle">Enhanced audience reach</div>
                    <div class="decorative-circle" aria-hidden="true"></div>
                </div>

                <!-- Stat Card 4 -->
                <div class="stat-card ani-heading" aria-label="Brand Exposure: 100 to 1000% – Massive visibility boost"
                    data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-wrapper" aria-hidden="true">
                        <!-- Brand Exposure - Eye/Visibility -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                            <path
                                d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                        </svg>
                    </div>
                    <div class="stat-label">Brand Exposure</div>
                    <div class="stat-value">100 to 1000%</div>
                    <div class="stat-subtitle">Massive visibility boost</div>
                    <div class="decorative-circle" aria-hidden="true"></div>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= About Clicknix SECTION ================= -->
    <section class="about-section" role="region" aria-label="About Clicknix – Best Digital Marketing Agency in India">
        <div class="container">

            <!-- Main Content Row -->
            <div class="row align-items-center mb-5">

                <!-- Left Content Column -->
                <div class="col-lg-7 col-md-12">
                    <span class="section-badge ani-heading" data-aos="fade-up" data-aos-duration="1000">About Us</span>

                    <h1 class="main-heading ani-heading" data-aos="fade-up" data-aos-duration="1000">
                        <span class="highlight ani-heading">Best Digital Marketing Agency in India</span> - Driving Results
                        and Growth
                    </h1>

                    <p class="description" data-aos="fade-up" data-aos-duration="1000">
                        Clicknix, known as the best digital marketing agency in India, delivers measurable outcomes
                        through data-driven strategies. With full-funnel digital marketing audits, we help you find growth
                        gaps and key opportunities to maximise conversions across all touchpoints.
                    </p>

                    <h3 class="features-title text-ani" data-aos="fade-up" data-aos-duration="1000">
                        Our Strategic Approach Includes:
                    </h3>

                    <ul class="features-list" data-aos="fade-up" data-aos-duration="1000">
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                            </svg>
                            <span>AI-Driven, Performance-Focused Marketing</span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                            </svg>
                            <span>Full-Funnel Digital Solutions for Higher ROI</span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                            </svg>
                            <span>Personalized, Multi-Platform Growth Strategies</span>
                        </li>
                    </ul>

                    <p class="conclusion" data-aos="fade-up" data-aos-delay="300" data-aos-duration="2000">
                        Together, these approaches create a powerful framework for long-term success. Our digital marketing
                        services use deep insights and proven methodologies to guide your brand toward the right audience,
                        better visibility, and stronger business performance.
                    </p>
                </div>

                <!-- Right Image Column -->
                <div class="col-lg-5 col-md-12">
                    <figure class="image-wrapper">
                        <img src="{{ asset('assets/images/home-img/best-digital-marketing-agency.webp') }}"
                            alt="Best Digital Marketing Agency For Driving Growth" width="534" height="534"
                            loading="lazy" data-aos="zoom-in-up" data-aos-duration="3000">
                    </figure>
                </div>

            </div>

            <!-- Explore Button Row -->
            <div class="row">
                <div class="col-12">
                    <div class="button-wrapper">
                        <button class="explore-button" id="exploreBtn" aria-label="Explore How We Drive Growth"
                            data-aos="fade-up" data-aos-duration="1000">
                            Explore How We Drive Growth
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" fill="currentColor"
                                aria-hidden="true">
                                <path
                                    d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Expanded Content Row -->
            <div class="row">
                <div class="col-12">
                    <div class="expanded-content" id="expandedContent">
                        <article class="expanded-inner">
                            <h3 class="expanded-heading" data-aos="fade-up" data-aos-duration="1000">How We Drive Growth
                                for Your Business</h3>
                            <p class="expanded-text" data-aos="fade-up" data-aos-duration="1000">
                                At Clicknix, growth happens when real customer challenges are understood and solved with
                                the right digital strategy. Our approach blends AI insights, performance tracking, and
                                proven digital frameworks to help businesses overcome visibility issues, low conversions,
                                and rising competition.
                            </p>
                            <p class="expanded-text" data-aos="fade-up" data-aos-duration="1000">
                                Many brands struggle to turn website traffic into qualified leads. Companies that use
                                data-driven strategies are <span class="stats-highlight">40% more likely to achieve
                                    consistent growth</span>. We identify gaps across your digital ecosystem and fix them
                                with targeted solutions delivering measurable results.
                            </p>
                            <p class="expanded-text" data-aos="fade-up" data-aos-duration="1000">
                                As a leading performance marketing agency, we know how difficult it is for businesses to
                                achieve real growth in today’s fast evolving digital environment. Many brands struggle with
                                no clear digital strategy, inefficient ad spend that results in poor ROAS, limited
                                visibility across search engines and LLM powered platforms, and a steady flow of unqualified
                                or low intent leads. These problems waste time and money.
                            </p>
                            <p class="expanded-text" data-aos="fade-up" data-aos-duration="1000">
                                Our digital marketing solutions create a clear, results-focused strategy that aligns all
                                channels to grow your business with confidence.
                            </p>
                        </article>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <div class="cta-form-wrapper">
        <section class="cta-section" id="banner_form">
            <div class="cta-wrapper">
                <div class="cta-text">
                    <h2>Ready to Improve Your <span>Digital Performance?</span></h2>
                    <p>Get a free consultation and learn how we optimise every channel for growth</p>
                </div>
                <div class="cta-form">
                    <form action="{{ route('enquiry.store') }}" method="POST">
                        @csrf
                        <div class="form-inline">
                            <div class="form-field">
                                <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}"
                                    required>
                            </div>

                            <div class="form-field">
                                <input type="email" name="email" placeholder="Email Address"
                                    value="{{ old('email') }}" required>
                            </div>

                            <div class="form-field">
                                <input type="tel" name="phone" placeholder="Phone Number"
                                    value="{{ old('phone') }}" required minlength="9" maxlength="14">
                            </div>

                            <div class="form-field">
                                <input type="text" name="message" required placeholder="website_link (Optional)"
                                    value="{{ old('message') }}">
                            </div>

                            <input type="hidden" name="website_link" id="website_link" value="Ready to grow">
                            <!-- <input type="hidden" name="current_page_url" value="{{ url()->current() }}"> -->
                            <!-- <input type="hidden" name="ez_key" value="vwizwyMJh0Hh2KGyBgZscPnoobaeic6"> -->
                            <input type="submit" class="submit-btn" value="Submit">
                        </div>
                    </form>
                </div>
                <div class="trust-badges">
                    <div class="badge">
                        <span class="badge-icon">⭐</span>
                        <span>16000+ Happy Clients</span>
                    </div>
                    <div class="badge">
                        <span class="badge-icon">🏆</span>
                        <span>Award Winning Agency</span>
                    </div>
                    <div class="badge">
                        <span class="badge-icon">🚀</span>
                        <span>16+ Years Experience</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- ================= Rankings Statistics SECTION ================= -->
        <section class="stats-numbers-section" role="region"
            aria-label="Clicknix Statistics – Data Driven Marketing Results">
            <div class="container">

                <!-- Section Header -->
                <!-- <header class="section-header">
                        <div class="badge-top ani-heading" data-aos="fade-up" data-aos-duration="1000">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                                <path
                                    d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z" />
                            </svg>
                            Numbers That Prove Our Impact
                        </div>

                        <h2 class="section-title ani-heading" data-aos="fade-up" data-aos-duration="1000">Stats That Define
                            Clicknix</h2>
                        <p class="section-subtitle" data-aos="fade-up" data-aos-duration="1000">
                            Data-Driven Results That Speak For Themselves
                        </p>
                    </header> -->

                <!-- Stats Row -->
                <!-- <div class="row justify-content-center">


                        <div class="col-lg-4 col-md-6 col-12">
                            <article class="stat-card" data-aos="fade-right">
                                <div class="stat-number"><span>9.4X</span></div>
                                <p class="stat-description">Average ROAS across all paid campaigns</p>
                            </article>
                        </div>


                        <div class="col-lg-4 col-md-6 col-12 position-relative middle-card-wrapper">
                            <div class="middle-border-left" aria-hidden="true"></div>
                            <div class="middle-border-right" aria-hidden="true"></div>
                            <article class="stat-card" data-aos="zoom-in">
                                <div class="stat-number"><span>162%</span></div>
                                <p class="stat-description">Year-over-Year Growth in Online Revenue</p>
                            </article>
                        </div>


                        <div class="col-lg-4 col-md-6 col-12">
                            <article class="stat-card" data-aos="fade-right">
                                <div class="stat-number"><span>127%</span></div>
                                <p class="stat-description">Growth in High-Intent MQLs (Marketing Qualified Leads)</p>
                            </article>
                        </div>

                    </div> -->
            </div>
        </section>
    </div>

    <!-- ================= Marketing Solutions by Clicknix SECTION ================= -->
    <div class="sticky-sections-wrapper">

        <!-- Section 1 - Marketing -->
        <section class="marketing-services-section one" role="region" aria-label="Marketing Solutions by Clicknix">
            <div class="content-wrapper">
                <div class="container">
                    <div class="row">
                        <!-- Image Column -->
                        <div class="col-md-4">
                            <div class="image-box" aria-hidden="true" data-aos="fade-up" data-aos-duration="1000">
                                <div class="decorative-circles">
                                    <div class="circle circle-1"></div>
                                    <div class="circle circle-2"></div>
                                    <div class="circle circle-3"></div>
                                </div>
                                <div class="image-icon"><img
                                        src="{{ asset('assets/images/home-img/Marketing-Solutions.jpg') }}"
                                        alt="Marketing-Solutions"></div>
                            </div>
                        </div>
                        <!-- Content Column -->
                        <div class="col-md-8">
                            <div class="section-badge" data-aos="fade-up" data-aos-duration="1000"><i
                                    class="fas fa-check-circle" aria-hidden="true"></i> <span>Marketing</span></div>
                            <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">Marketing <span
                                    class="highlight">Solutions</span></h2>
                            <p class="section-description" data-aos="fade-up" data-aos-duration="1000">
                                We help brands build stronger search visibility, attract high-intent traffic, and generate
                                predictable leads with smart, data-powered digital strategies. Clicknix creates
                                customised growth solutions that strengthen your online presence and support long-term
                                business success.
                            </p>

                            <!-- Core Services -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-rocket" aria-hidden="true"></i> Core
                                        Services</h3>
                                </div>
                                <div class="services-list">
                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/seo-services.html">SEO Services</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/local-seo-services.html">Local SEO</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/ecommerce-seo-services.html">Ecommerce SEO</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/amazon-seo-services.html">Amazon SEO</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/google-map-marketing.html">Google Map
                                            Marketing</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/social-media-marketing-services.html">
                                            Social Media Marketing
                                        </a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/ppc-services-india.html">PPC Advertising</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/bing-ads-agency.html">Bing Ads Management</a>
                                    </div>

                                    <div class="service-item">
                                        <a href="https://www.clicknix.in/meta-ads-agency.html">Meta Ads</a>
                                    </div>

                                </div>
                            </div>

                            <!-- Key Tools -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-tools" aria-hidden="true"></i> Key Tools
                                    </h3>
                                </div>
                                <div class="tools-grid" id="toolsGrid1">
                                    <div class="tool-card">Google Analytics</div>
                                    <div class="tool-card">Google Search Console</div>
                                    <div class="tool-card">Heatmap Analysis</div>
                                    <div class="tool-card">AHREFs</div>
                                    <div class="tool-card">SEMRUSH</div>
                                    <div class="tool-card">Screamingfrog</div>
                                    <div class="tool-card">Meta Business Suite</div>
                                    <div class="tool-card">Hootsuite</div>
                                </div>
                                <button class="read-more-btn" onclick="toggleList('toolsGrid1', this)">Read More <i
                                        class="fas fa-chevron-down" aria-hidden="true"></i></button>
                            </div>

                            <a href="https://www.clicknix.in/contact-us.html" class="theme-btn" data-aos="fade-up"
                                data-aos-duration="1000">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                                </div>
                                <span class="btn-text">Start Marketing Growth </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2 - Branding -->
        <section class="marketing-services-section two" role="region" aria-label="Branding Solutions by Clicknix">
            <div class="content-wrapper">
                <div class="container">
                    <div class="row">
                        <!-- Content Column -->
                        <div class="col-md-8">
                            <div class="section-badge" data-aos="fade-up" data-aos-duration="1000"><i
                                    class="fas fa-check-circle" aria-hidden="true"></i> <span>Branding</span></div>
                            <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">Branding <span
                                    class="highlight">Solutions</span></h2>
                            <p class="section-description" data-aos="fade-up" data-aos-duration="1000">
                                We help businesses communicate their value, create a strong visual identity, and build trust
                                through consistent branding. From shaping audience perception to strengthening long-term
                                recall, we ensure your brand stands out with confidence.
                            </p>

                            <!-- Core Services -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-palette" aria-hidden="true"></i> Core
                                        Services</h3>
                                </div>
                                <div class="services-list">
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/online-reputation-management-services.html">Online
                                            Reputation Management</a></div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/content-marketing-packages.html">Content
                                            Marketing</a></div>
                                    <div class="service-item">Review Management</div>
                                    <div class="service-item">Rebranding</div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/logo-design-services.html">Logo Designing</a>
                                    </div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/graphic-design-services.html">Creative Graphic
                                            Design</a></div>
                                    <div class="service-item">Crisis Management</div>
                                </div>
                            </div>

                            <!-- Key Tools -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-tools" aria-hidden="true"></i> Key Tools
                                    </h3>
                                </div>
                                <div class="tools-grid" id="toolsGrid2">
                                    <div class="tool-card">Adobe Creative Cloud</div>
                                    <div class="tool-card">SEMrush</div>
                                    <div class="tool-card">Brand Monitoring</div>
                                    <div class="tool-card">Google Alerts</div>
                                    <div class="tool-card">Brand Mention</div>
                                    <div class="tool-card">Brandwatch</div>
                                    <div class="tool-card">Screamingfrog</div>
                                    <div class="tool-card">Trustpilot</div>
                                    <div class="tool-card">Hootsuite</div>
                                    <div class="tool-card">Canva</div>
                                </div>
                                <button class="read-more-btn" onclick="toggleList('toolsGrid2', this)">Read More <i
                                        class="fas fa-chevron-down" aria-hidden="true"></i></button>
                            </div>

                            <a href="https://www.clicknix.in/contact-us.html" class="theme-btn" data-aos="fade-up"
                                data-aos-duration="1000">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                                </div>
                                <span class="btn-text">Build Brand Authority </span>
                            </a>
                        </div>

                        <!-- Image Column -->
                        <div class="col-md-4">
                            <div class="image-box" aria-hidden="true" data-aos="fade-up" data-aos-duration="1000">
                                <div class="decorative-circles">
                                    <div class="circle circle-1"></div>
                                    <div class="circle circle-2"></div>
                                    <div class="circle circle-3"></div>
                                </div>
                                <div class="image-icon"><img
                                        src="https://www.clicknix.in/assets/images/home-img/brand-solution.jpg "
                                        alt="brand-solution"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3 - Website / Apps Development -->
        <section class="marketing-services-section three" role="region"
            aria-label="Website and App Development by Clicknix">
            <div class="content-wrapper">
                <div class="container">
                    <div class="row">
                        <!-- Image Column -->
                        <div class="col-md-4">
                            <div class="image-box" aria-hidden="true" data-aos="fade-up" data-aos-duration="1000">
                                <div class="decorative-circles">
                                    <div class="circle circle-1"></div>
                                    <div class="circle circle-2"></div>
                                    <div class="circle circle-3"></div>
                                </div>
                                <div class="image-icon"><img
                                        src="{{ asset('assets/images/home-img/website-app-development.jpg') }}"
                                        alt="website-app-development"></div>
                            </div>
                        </div>
                        <!-- Content Column -->
                        <div class="col-md-8">
                            <div class="section-badge" data-aos="fade-up" data-aos-duration="1000"><i
                                    class="fas fa-check-circle" aria-hidden="true"></i> <span>Website / Apps</span></div>
                            <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">Website &amp; App <span
                                    class="highlight">Development</span></h2>
                            <p class="section-description" data-aos="fade-up" data-aos-duration="1000">
                                Create fast, modern, and user-friendly websites or apps. We design and build digital
                                platforms that look great, perform smoothly, and turn visitors into customers. Every element
                                is optimized for growth and scalability.
                            </p>

                            <!-- Core Services -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-code" aria-hidden="true"></i> Core
                                        Services</h3>
                                </div>
                                <div class="services-list" id="servicesList3">
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/web-design-company-india.html">Website
                                            Design</a></div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/web-development-company-india.html">Website
                                            Development</a></div>
                                    <div class="service-item">App Store Marketing</div>
                                    <div class="service-item">UI/UX Design</div>
                                    <div class="service-item">Custom Web Applications</div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/mobile-application-development.html">Mobile
                                            App Development</a></div>
                                    <div class="service-item"><a
                                            href="https://www.clicknix.in/shopify-development-agency.html">Shopify
                                            Development</a></div>
                                </div>
                            </div>

                            <!-- Key Technologies -->
                            <div class="service-card" data-aos="fade-up" data-aos-duration="1000">
                                <div class="category-header">
                                    <h3 class="category-title"><i class="fas fa-cogs" aria-hidden="true"></i> Key
                                        Technologies</h3>
                                </div>
                                <div class="tools-grid">
                                    <div class="tool-card">PHP</div>
                                    <div class="tool-card">Java</div>
                                    <div class="tool-card">Shopify</div>
                                    <div class="tool-card">React</div>
                                    <div class="tool-card">Angular</div>
                                    <div class="tool-card">Adobe Commerce</div>
                                    <div class="tool-card">WooCommerce</div>
                                    <div class="tool-card">PrestaShop</div>
                                    <div class="tool-card">Drupal</div>
                                    <div class="tool-card">Flutter</div>
                                    <div class="tool-card">React Native</div>
                                </div>
                                <button class="read-more-btn" onclick="toggleList('toolsGrid3', this)">Read More <i
                                        class="fas fa-chevron-down" aria-hidden="true"></i></button>
                            </div>

                            <a href="https://www.clicknix.in/contact-us.html" class="theme-btn" data-aos="fade-up"
                                data-aos-duration="1000">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right" aria-hidden="true"></i></div>
                                </div>
                                <span class="btn-text">Explore Website &amp; App Solutions</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <!-- ================= Problems Clicknix Solves SECTION ================= -->
    <section class="problems-section" role="region" aria-label="Problems Clicknix Solves">

        <!-- Floating Shapes -->
        <svg class="floating-shape shape-1" width="100" height="100" viewBox="0 0 100 100" fill="#f5c400"
            aria-hidden="true">
            <circle cx="50" cy="50" r="50" />
        </svg>
        <svg class="floating-shape shape-2" width="80" height="80" viewBox="0 0 80 80" fill="#11559b"
            aria-hidden="true">
            <rect width="80" height="80" rx="20" />
        </svg>
        <svg class="floating-shape shape-3" width="120" height="120" viewBox="0 0 120 120" fill="#f5c400"
            aria-hidden="true">
            <polygon points="60,10 110,90 10,90" />
        </svg>

        <!-- Accent Lines -->
        <div class="accent-line accent-line-1" aria-hidden="true"></div>
        <div class="accent-line accent-line-2" aria-hidden="true"></div>
    </section>

    <!-- ================= Client Growth SECTION ================= -->
    <div class="tabs-wrapper case-study-wrapper">

        <div class="section-header">

            <h2 class="section-heading" data-aos="fade-up" data-aos-duration="1000">Growth You Can Measure + Results You
                Can Trust</h2>
            <p class="section-subtitle  " data-aos="fade-up" data-aos-duration="1000">
                Explore the challenges our clients faced and how our data-driven digital marketing services
                delivered clear, measureable improvements.
            </p>
        </div>
        <div class="tabs-container">
            <div class="custom-tabs" id="customTabs">
                <button class="tab-btn active" data-tab="travel" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-plane"></i>
                    <span>Travel Industry</span>
                </button>
                <button class="tab-btn" data-tab="ecommerce" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-shopping-cart"></i>
                    <span>E-commerce</span>
                </button>
                <button class="tab-btn" data-tab="b2b" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-handshake"></i>
                    <span>B2B Sales</span>
                </button>
                <button class="tab-btn" data-tab="photography" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-camera"></i>
                    <span>Photography</span>
                </button>
                <button class="tab-btn" data-tab="education" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-graduation-cap"></i>
                    <span>Education</span>
                </button>
                <button class="tab-btn" data-tab="saas" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-cloud"></i>
                    <span>SaaS</span>
                </button>
                <button class="tab-btn" data-tab="healthcare" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-heartbeat"></i>
                    <span>Healthcare</span>
                </button>
                <button class="tab-btn" data-tab="local" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Local Service</span>
                </button>
                <button class="tab-btn" data-tab="construction" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-hard-hat"></i>
                    <span>Construction</span>
                </button>
                <button class="tab-btn" data-tab="realestate" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-home"></i>
                    <span>Real Estate</span>
                </button>
            </div>

            <!-- Travel Industry -->
            <div class="tab-content-wrapper active" id="travel">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">EASE TRAVELS | USA &
                                INDIA</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Over-reliance on OTAs
                                (72%) increased commission costs. Organic traffic stalled at 18K/month, while paid ads
                                delivered a weak 1.4x ROAS, limiting scalable growth.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Destination-based
                                search strategy, high-conversion landing pages for US travellers, Performance Max with Meta
                                retargeting, and GA4-driven conversion tracking.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="{{ asset('assets/images/home-img/case-study/Travel-Industry.webp') }}"
                                alt="Travel Industry" class="case-image">
                        </div>


                    </div>
                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">+189%</div>
                                    <div class="metric-label">Organic Traffic</div>
                                    <div class="metric-change">18K → 52K/month</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-calendar-check"></i></div>
                                    <div class="metric-value">+259%</div>
                                    <div class="metric-label">Direct Bookings</div>
                                    <div class="metric-change">320 → 1,150/month</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">4.1x</div>
                                    <div class="metric-label">Paid Ads ROAS</div>
                                    <div class="metric-change">from 1.4x</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-arrow-up"></i></div>
                                    <div class="metric-value">3.5x</div>
                                    <div class="metric-label">Revenue Growth</div>
                                    <div class="metric-change">OTA dependency → 38%</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">3.5× Revenue Growth
                                & OTA dependency reduced to 38%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- E-commerce -->
            <div class="tab-content-wrapper" id="ecommerce">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">THREAD CO. | UK &
                                CANADA</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Despite steady
                                traffic, conversions remained low at 0.9% with 74% cart abandonment. Weak branded search
                                presence and inefficient paid spend limited scalable revenue growth.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Funnel-based SEO
                                across category and product intent, Google Shopping restructuring, site speed and checkout
                                UX optimization, supported by email and paid retargeting loops.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="https://www.clicknix.in/assets/images/home-img/case-study/E-commerce-Scaling.webp"
                                alt="E-commerce" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-percentage"></i></div>
                                    <div class="metric-value">3x</div>
                                    <div class="metric-label">Conversion Rate</div>
                                    <div class="metric-change">0.9% → 2.7%</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">3.0x</div>
                                    <div class="metric-label">Monthly Revenue</div>
                                    <div class="metric-change">£68K → £210K</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-ad"></i></div>
                                    <div class="metric-value">5.3x</div>
                                    <div class="metric-label">Paid ROAS</div>
                                    <div class="metric-change">up from 2.2x</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-shopping-cart"></i></div>
                                    <div class="metric-value">49%</div>
                                    <div class="metric-label">Cart Abandonment</div>
                                    <div class="metric-change">reduced from 74%</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">Conversion rate
                                tripled with 3.0x revenue growth</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- B2B Sales -->
            <div class="tab-content-wrapper" id="b2b">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">FOAM INDUSTRIES |
                                INDIA & DUBAI</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content">The website functioned only as a brochure with zero inbound leads.
                                Sales relied heavily on exhibitions and referrals, limiting international reach and slowing
                                the sales cycle.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">High-intent B2B
                                keyword targeting, industry-specific landing pages, LinkedIn ABM campaigns for procurement
                                decision-makers, and CRM-led lead scoring.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/B2B-Sales.webp"
                                alt="B2B Sales" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-users"></i></div>
                                    <div class="metric-value">48-62</div>
                                    <div class="metric-label">Qualified Leads/Month</div>
                                    <div class="metric-change">from 0-3</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-percentage"></i></div>
                                    <div class="metric-value">65%</div>
                                    <div class="metric-label">SQL Conversion</div>
                                    <div class="metric-change">high-intent inquiries</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-rupee-sign"></i></div>
                                    <div class="metric-value">₹2,100</div>
                                    <div class="metric-label">Cost Per Lead</div>
                                    <div class="metric-change">highly efficient</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">₹3.8 Cr</div>
                                    <div class="metric-label">Pipeline Generated</div>
                                    <div class="metric-change">6 deals/month</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">₹3.8 Cr pipeline
                                with 6 deals/month</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Photography -->
            <div class="tab-content-wrapper" id="photography">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">FRAME STUDIOS |
                                USA</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Bookings were
                                inconsistent and heavily Instagram-dependent. Low Google visibility restricted local
                                discovery and made revenue unpredictable.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Local SEO and
                                Google Business optimization, portfolio-driven landing pages, wedding and corporate
                                photography ad funnels, supported by WhatsApp and form automation.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/photography.webp"
                                alt="Photography" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results (4
                                Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-calendar-check"></i></div>
                                    <div class="metric-value">32-38</div>
                                    <div class="metric-label">Bookings/Month</div>
                                    <div class="metric-change">from 8-10</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-users"></i></div>
                                    <div class="metric-value">65</div>
                                    <div class="metric-label">Organic Leads/Month</div>
                                    <div class="metric-change">from 12</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">$28</div>
                                    <div class="metric-label">Cost Per Lead</div>
                                    <div class="metric-change">down from $92</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">4x</div>
                                    <div class="metric-label">Booking Growth</div>
                                    <div class="metric-change">70% organic contribution</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">4× booking growth
                                with 70% organic contribution</span>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Education -->
            <div class="tab-content-wrapper" id="education">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">SKILLS ACADEMY |
                                INDIA & UK</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Despite high
                                traffic, enrollments remained low due to funnel drop-offs and poor lead quality, resulting
                                in high acquisition costs and inefficient growth.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Course-intent
                                keyword mapping, webinar-led and lead magnet funnels, stage-based retargeting, and funnel
                                optimisation using heatmap insights.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/education.webp"
                                alt="Education" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results (6
                                Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-rupee-sign"></i></div>
                                    <div class="metric-value">₹420</div>
                                    <div class="metric-label">Cost Per Lead</div>
                                    <div class="metric-change">down from ₹1,450</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-user-graduate"></i></div>
                                    <div class="metric-value">410</div>
                                    <div class="metric-label">Monthly Enrollments</div>
                                    <div class="metric-change">from 120</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-percentage"></i></div>
                                    <div class="metric-value">3.9%</div>
                                    <div class="metric-label">Conversion Rate</div>
                                    <div class="metric-change">up from 1.2%</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">240%</div>
                                    <div class="metric-label">Revenue Growth</div>
                                    <div class="metric-change">improved lead quality</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">410 monthly
                                enrollments with 240% revenue growth</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SaaS -->
            <div class="tab-content-wrapper" id="saas">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge" data-aos="fade-up" data-aos-duration="1000">CLOUD | USA</span>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">Paid campaigns were
                                inefficient, burning budget with low-quality demos. SEO had no meaningful contribution, and
                                demo-to-paid conversion remained weak, limiting predictable ARR growth.</p>

                            <div class="section-title" data-aos="fade-up" data-aos-duration="1000">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content" data-aos="fade-up" data-aos-duration="1000">BOFU keyword
                                targeting, high-intent comparison pages, demo funnel optimization, and aligned paid–organic
                                acquisition strategy.</p>


                        </div>

                        <div class="case-image-wrapper" data-aos="fade-up" data-aos-duration="1000">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/saas.webp"
                                alt="SaaS" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title" data-aos="fade-up" data-aos-duration="1000">Impact & Results (8
                                Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-desktop"></i></div>
                                    <div class="metric-value">310</div>
                                    <div class="metric-label">Demos/Month</div>
                                    <div class="metric-change">up from 95</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">$420</div>
                                    <div class="metric-label">CAC</div>
                                    <div class="metric-change">down from $1,180</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-percentage"></i></div>
                                    <div class="metric-value">21%</div>
                                    <div class="metric-label">Demo-to-Paid</div>
                                    <div class="metric-change">from 8%</div>
                                </div>
                                <div class="metric-card" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">+$1.2M</div>
                                    <div class="metric-label">ARR Impact</div>
                                    <div class="metric-change">predictable growth</div>
                                </div>
                            </div>

                            <span class="result-badge" data-aos="fade-up" data-aos-duration="1000">+$1.2M ARR with
                                predictable growth</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Healthcare -->
            <div class="tab-content-wrapper" id="healthcare">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge">CLINICS | INDIA & DUBAI</span>

                            <div class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content">Low online trust and weak reviews limited patient acquisition in a
                                highly competitive market, resulting in high booking costs and heavy walk-in dependence.</p>

                            <div class="section-title">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content">Google reviews and ORM strategy, location-wise landing pages,
                                appointment-focused ad campaigns, and call tracking with performance analytics.</p>


                        </div>

                        <div class="case-image-wrapper">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/healthcare.webp"
                                alt="Healthcare" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title">Impact & Results (4 Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-star"></i></div>
                                    <div class="metric-value">4.8★</div>
                                    <div class="metric-label">Review Rating</div>
                                    <div class="metric-change">trust-led scaling</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-users"></i></div>
                                    <div class="metric-value">285</div>
                                    <div class="metric-label">Patient Bookings/Month</div>
                                    <div class="metric-change">significant growth</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">-60%</div>
                                    <div class="metric-label">Booking Cost</div>
                                    <div class="metric-change">reduced significantly</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">75%</div>
                                    <div class="metric-label">Online Acquisition</div>
                                    <div class="metric-change">from walk-in dependence</div>
                                </div>
                            </div>

                            <span class="result-badge">Scaled patient acquisition through trust-led digital
                                presence</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Local Service -->
            <div class="tab-content-wrapper" id="local">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge">MOLD SOLUTIONS | USA</span>

                            <div class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content">Lead generation relied heavily on referrals with poor Google Maps
                                visibility. High ad CPCs delivered low call volume, limiting emergency job bookings.</p>

                            <div class="section-title">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content">Local SEO targeting emergency-intent keywords, service-area Google
                                Business optimization, call-only and local service ads, supported by heatmap and call
                                tracking.</p>


                        </div>

                        <div class="case-image-wrapper">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/local-service.webp"
                                alt="Local Service" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title">Impact & Results (5 Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-phone"></i></div>
                                    <div class="metric-value">120-145</div>
                                    <div class="metric-label">Calls/Month</div>
                                    <div class="metric-change">from 25-30</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div class="metric-value">Top 3</div>
                                    <div class="metric-label">Google Maps Rankings</div>
                                    <div class="metric-change">from page 2-3</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">$48</div>
                                    <div class="metric-label">Cost Per Lead</div>
                                    <div class="metric-change">down from $180</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">4.5x</div>
                                    <div class="metric-label">Booked Jobs</div>
                                    <div class="metric-change">emergency remediation</div>
                                </div>
                            </div>

                            <span class="result-badge">Dominated local search to drive emergency service demand</span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Construction -->
            <div class="tab-content-wrapper" id="construction">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge">PROJECTS | UK</span>

                            <div class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content">The website generated inquiries but lacked qualified leads,
                                resulting in long sales cycles, low close rates, and time spent on low-value projects.
                                Visibility for commercial contractor searches was weak.</p>

                            <div class="section-title">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content">Project-value-based keyword segmentation, construction-type landing
                                pages, high-intent Google and LinkedIn ads, and CRM-driven lead qualification logic.</p>


                        </div>

                        <div class="case-image-wrapper">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/Construction-Leads.webp"
                                alt="Construction" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title">Impact & Results (7 Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-percentage"></i></div>
                                    <div class="metric-value">72%</div>
                                    <div class="metric-label">Lead Qualification Rate</div>
                                    <div class="metric-change">from 38%</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-users"></i></div>
                                    <div class="metric-value">65</div>
                                    <div class="metric-label">Leads/Month</div>
                                    <div class="metric-change">up from 18</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-pound-sign"></i></div>
                                    <div class="metric-value">£95</div>
                                    <div class="metric-label">Cost Per Qualified Lead</div>
                                    <div class="metric-change">down from £310</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">£240K</div>
                                    <div class="metric-label">Avg Project Value</div>
                                    <div class="metric-change">up from £85K</div>
                                </div>
                            </div>

                            <span class="result-badge">Attracted higher-value construction opportunities</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Real Estate -->
            <div class="tab-content-wrapper" id="realestate">
                <div class="case-card">
                    <div class="case-content">
                        <div>
                            <span class="client-badge">REALTY | CANADA</span>

                            <div class="section-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                The Challenge
                            </div>
                            <p class="section-content">The website generated inquiries but lacked qualified leads,
                                resulting in long sales cycles, low close rates, and time spent on low-value projects.
                                Visibility for commercial contractor searches was weak.</p>

                            <div class="section-title">
                                <i class="fas fa-lightbulb"></i>
                                The Solution
                            </div>
                            <p class="section-content">Project-value-based keyword segmentation, construction-type landing
                                pages, high-intent Google and LinkedIn ads, and CRM-driven lead qualification logic.</p>


                        </div>

                        <div class="case-image-wrapper">
                            <img src="https://www.ezrankings.com/assets/images/home-img/case-study/Real-Estate.webp"
                                alt="Real Estate" class="case-image">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="bottom-wrapper">
                            <h3 class="impact-title">Impact & Results (6 Months)</h3>
                            <div class="metrics-grid">
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-dollar-sign"></i></div>
                                    <div class="metric-value">$24</div>
                                    <div class="metric-label">Cost Per Lead</div>
                                    <div class="metric-change">down from $72</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-handshake"></i></div>
                                    <div class="metric-value">11-14</div>
                                    <div class="metric-label">Closings/Month</div>
                                    <div class="metric-change">up from 3-4</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-users"></i></div>
                                    <div class="metric-value">165</div>
                                    <div class="metric-label">Leads/Month</div>
                                    <div class="metric-change">from 45</div>
                                </div>
                                <div class="metric-card">
                                    <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                                    <div class="metric-value">42%</div>
                                    <div class="metric-label">Portal Dependency</div>
                                    <div class="metric-change">reduced from 78%</div>
                                </div>
                            </div>

                            <span class="result-badge">Reduced portal dependency by building direct buyer demand</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ================= Industry-Focused Digital Expertise SECTION ================= -->
    <section class="industry-section" role="region" aria-label="Industry-Focused Digital Expertise">
        <div class="container">

            <!-- Section Heading -->
            <h2 class="section-heading text-center ani-heading" data-aos="fade-up" data-aos-duration="1000">
                Industry-Focused Digital Expertise
            </h2>
            <p class="section-subtitle text-center" data-aos="fade-up" data-aos-duration="1000">
                We understand the unique challenges businesses face across industries. Using data, market insights, and user
                behavior, we build campaigns that increase visibility, attract high-quality leads, and accelerate digital
                growth.
            </p>

            <!-- Industry Tags Grid -->
            <div class="industry-tags" role="list" data-aos="fade-up" data-aos-duration="1000">
                <div class="industry-tag" role="listitem"><span class="tag-icon">🛒</span> Ecommerce</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🏠</span> Real Estate</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🏥</span> Healthcare</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">👗</span> Fashion & Apparel</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">💎</span> Jewelry & Luxury Brands
                </div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🚗</span> Automotive</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🏭</span> B2B Brand</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🔧</span> Home Services</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">📦</span> Consumer Goods</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🎓</span> Education & EdTech</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">⚙️</span> Manufacturing</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🛍️</span> D2C Brands</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">💻</span> SaaS & Technology</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">🍽️</span> Food & Beverage</div>
                <div class="industry-tag" role="listitem"><span class="tag-icon">💰</span> Finance</div>
            </div>

        </div>
    </section>

    <!-- ================= Company Timeline SECTION ================= -->
    <section class="custom-timeline-section" role="region" aria-label="Company Timeline" style="display:none">
        <div class="yearly-timeline-wrapper">
            <div class="timeline-main-container">

                <!-- Yearly Content -->
                <div class="year-content-container">

                    <!-- 2010 -->
                    <div class="single-year-content active-year" id="year-content-2010">
                        <figure data-scroll data-scroll-speed="1">
                            <div class="year-visual-image" data-aos="fade-up" data-aos-duration="1000">
                                <img src="https://www.ezrankings.com/assets/images/home-img/year-2010.png"
                                    alt="2010 - The Foundation">
                            </div>
                        </figure>
                        <div class="content" style="width: 45%;" data-aos="fade-up" data-aos-duration="1000">
                            <div class="year-title-container">
                                <div class="year-f">2010</div>
                            </div>
                            <h3 data-aos="fade-up" data-aos-duration="1000">The Foundation</h3>
                            <p class="year-description font-size-base white-text font-weight-medium" data-aos="fade-up"
                                data-aos-duration="1000">
                                Clicknix was founded with a strong mission to help businesses succeed online through
                                ethical SEO and transparent digital marketing practices. What started as a small initiative
                                soon became a performance-focused agency driven by results and client trust.
                            </p>
                        </div>
                    </div>

                    <!-- 2011 -->
                    <div class="single-year-content" id="year-content-2011">
                        <figure data-scroll data-scroll-speed="1">
                            <div class="year-visual-image">
                                <img src="https://www.ezrankings.com/assets/images/home-img/year-2011.jpg"
                                    alt="2011 - Strengthening SEO Expertise">
                            </div>
                        </figure>
                        <div class="content" style="width: 45%;">
                            <div class="year-title-container">
                                <div class="year-f">2011</div>
                            </div>
                            <h3>Strengthening SEO Expertise</h3>
                            <p class="year-description font-size-base white-text font-weight-medium">
                                In 2011, we refined our SEO methodologies by focusing on search engine best practices,
                                content optimization, and technical SEO. This year helped us establish a strong reputation
                                for delivering sustainable organic growth.
                            </p>
                        </div>
                    </div>

                    <!-- 2012 -->
                    <div class="single-year-content" id="year-content-2012">
                        <figure data-scroll data-scroll-speed="1">
                            <div class="year-visual-image">
                                <img src="https://www.ezrankings.com/assets/images/home-img/year-2012.jpg"
                                    alt="2012 - Growing Client Trust">
                            </div>
                        </figure>
                        <div class="content" style="width: 45%;">
                            <div class="year-title-container">
                                <div class="year-f">2012</div>
                            </div>
                            <h3>Growing Client Trust</h3>
                            <p class="year-description font-size-base white-text font-weight-medium">
                                As client success stories grew, Clicknix expanded its service offerings and built
                                long-term partnerships across industries. Our emphasis on data-driven strategies helped
                                businesses improve visibility and online engagement.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Timeline Scroller -->
                <div class="timeline-scroller-container">
                    <ul class="timeline-horizontal" role="list">
                        <span class="timeline-progress-line progress-active"></span>

                        <li class="year-timeline-tab active-tab progress-tab" data-year="2010" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2010</span>
                        </li>

                        <li class="year-timeline-tab progress-tab" data-year="2011" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2011</span>
                        </li>

                        <li class="year-timeline-tab progress-tab" data-year="2012" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2012</span>
                        </li>

                        <!-- Remaining Years -->
                        <li class="year-timeline-tab" data-year="2018" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2018</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2019" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2019</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2020" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2020</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2021" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2021</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2022" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2022</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2023" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2023</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2024" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2024</span>
                        </li>
                        <li class="year-timeline-tab" data-year="2025" role="listitem">
                            <span class="timeline-dot"></span>
                            <span class="timeline-year-label font-size-medium font-weight-normal">2025</span>
                        </li>

                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= Performance Marketing Results SECTION ================= -->
    <section class="results-section" role="region" aria-label="Performance Marketing Results">
        <div class="container">
            <div class="row align-items-start">
                <!-- Left Column: Title + Intro -->
                <div class="col-lg-5">
                    <h2 class="section-title ani-heading" data-aos="fade-up" data-aos-duration="1000">
                        The Results You Need <br><span class="highlight">From the Best Performance Marketing Agency</span>
                    </h2>
                    <p class="intro-text" data-aos="fade-up" data-aos-duration="1000">
                        At Clicknix, we provide digital marketing services that help you achieve your business goals
                        quickly and efficiently. Using AI insights, LLM-based optimization, and proven strategies, we give
                        your brand the support it needs to grow. Our work with top technology platforms helps us deliver
                        strong results across every channel.<br><br>
                        Our proven case studies and client reviews show why we are a trusted digital marketing company in
                        India.
                    </p>
                </div>
                <!-- Right Column: Expandable Services -->
                <div class="col-lg-7">
                    <div class="services-list">
                        <div class="service-item " data-aos="fade-up" data-aos-delay="300" data-aos-duration="1000">
                            <div class="service-header">
                                <div class="service-title">Omnichannel Digital Visibility</div>
                                <div class="toggle-icon">+</div>
                            </div>
                            <div class="service-content">
                                <p>At Clicknix, the best digital marketing company in India, we make sure your brand is
                                    easy to find across all major online platforms. We help you stay visible on Google
                                    Search, Google Maps, social media channels, PPC ads, Amazon, AI-powered platforms,
                                    LLM-based search and through content and reputation-building channels. This gives your
                                    brand a strong and consistent presence wherever your audience is active.</p>
                                <p>By aligning all these channels, we help your business connect with more people and
                                    maintain a strong online presence. With our omnichannel visibility solutions, your brand
                                    appears in all the right places, helping you attract more customers and grow faster.</p>
                            </div>
                        </div>
                        <div class="service-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1200">
                            <div class="service-header">
                                <div class="service-title">High-Intent MQLs (Marketing Qualified Leads)</div>
                                <div class="toggle-icon">+</div>
                            </div>
                            <div class="service-content">
                                <p>Traffic alone does not help a business grow. You need people who are genuinely interested
                                    in what you offer. As the best digital marketing agency in India, Clicknix focuses on
                                    generating high-intent MQLs, helping you connect with leads who are more likely to
                                    become paying customers.</p>
                                <p>We use data-driven targeting, AI-powered insights and intent-based marketing strategies
                                    to reach users at the right moment with the right message. With SEO, PPC, social ads and
                                    strategic content funnels, we bring you leads that are relevant, engaged and ready to
                                    take action. This method improves conversions, lowers acquisition costs and strengthens
                                    your sales pipeline.</p>
                            </div>
                        </div>
                        <div class="service-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1400">
                            <div class="service-header">
                                <div class="service-title">Performance-Driven Results</div>
                                <div class="toggle-icon">+</div>
                            </div>
                            <div class="service-content">
                                <p>At Clicknix, we focus on results that truly matter for your business. As the best
                                    digital marketing company in India, we design strategies that are guided by data,
                                    performance insights and real user behavior. Our goal is not just to run campaigns but
                                    to ensure every effort contributes to measurable growth.</p>
                                <p>We track key metrics across SEO, PPC, social media and content marketing to understand
                                    what is working and where improvements are needed. With the help of AI-driven analysis
                                    and continuous optimisation, we fine-tune campaigns to deliver stronger ROI, higher
                                    engagement and consistent performance. This approach ensures your marketing budget is
                                    used wisely and generates real business outcomes you can trust.</p>
                            </div>
                        </div>
                        <div class="service-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1600">
                            <div class="service-header">
                                <div class="service-title">Guaranteed ROAS (Based on Industry and Budget)*</div>
                                <div class="toggle-icon">+</div>
                            </div>
                            <div class="service-content">
                                <p>As the best digital performance marketing agency, we set clear performance benchmarks and
                                    work toward delivering a guaranteed ROAS (Return on Ad Spend) that aligns with your
                                    industry and budget. This guarantees that your investment is aligned with transparent
                                    performance goals and proven results.</p>
                                <p>Through precise targeting, AI-driven optimisation, and continuous campaign refinement, we
                                    maximise efficiency while minimising wasted spend. Our digital marketing team adjusts
                                    strategies in real time to keep performance on track, helping you achieve better returns
                                    and more predictable growth. This approach gives you confidence that your budget is
                                    being used effectively and delivers the results you expect.</p>
                            </div>
                        </div>
                        <div class="service-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1800">
                            <div class="service-header">
                                <div class="service-title">LLM-Optimized Search and Brand Visibility</div>
                                <div class="toggle-icon">+</div>
                            </div>
                            <div class="service-content">
                                <p>As search behaviour shifts toward AI and large language models (LLMs), brands must be
                                    discoverable beyond traditional search engines. At Clicknix, the best digital
                                    marketing agency, we help your business stay visible across AI-driven platforms like
                                    ChatGPT, Gemini, Perplexity, Copilot and AI Overview summaries where customers now look
                                    for answers, recommendations and solutions.</p>
                                <p>We optimise your content, brand signals and overall digital presence so LLMs can
                                    understand, prioritise and highlight your business in relevant search responses. This
                                    ensures your brand remains visible across LLM-powered platforms and reaches users at the
                                    exact moment they are seeking information.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= CLUTCH TESTIMONIAL SECTION ================= -->
    <section class="clutch-testimonial-section" role="region" aria-label="Client Testimonials">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">What Our Clients Have To Say
                </h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-duration="1000">We’ve partnered with more than
                    16K clients, and we truly value every relationship. Here’s what they share about our performance
                    marketing experience.</p>
            </div>

            <div class="clutch-testimonials-container">
                <!-- Clutch Card -->
                <div class="clutch-card">
                    <div class="clutch-logo" data-aos="fade-up" data-aos-duration="1000">Join us and become our next
                        success story</div>
                    <div class="stars" data-aos="fade-up" data-aos-duration="1000">
                        <span class="star">★</span><span class="star">★</span><span class="star">★</span><span
                            class="star">★</span><span class="star">★</span>
                    </div>
                    <a href="https://www.clicknix.in/testimonial.html" class="clutch-btn" target="_blank"
                        rel="noopener noreferrer" data-aos="fade-up" data-aos-duration="1000">View Verified Reviews <i
                            class="fas fa-arrow-right"></i></a>
                    <div class="clutch-reviews" data-aos="fade-up" data-aos-duration="1000">
                        <div class="clutch-icon">C</div>
                        <span>600+ reviews</span>
                    </div>
                </div>

                <div class="arrow-testi" data-aos="fade-up" data-aos-duration="1000">
                    <i class="fas fa-chevron-left arrow prev-arrow"></i>
                    <i class="fas fa-chevron-right arrow next-arrow"></i>
                </div>

                <!-- Slider -->
                <div class="slider-wrapper">
                    <div class="clutch-testimonials-slider" id="clutch-testimonialsSlider">

                        <!-- Testimonial 1 -->
                        <article class="clutch-testimonial-card" data-aos="fade-up" data-aos-duration="1000">
                            <div class="client-header">
                                <div class="client-avatar">
                                    <img src="{{ asset('assets/images/testimonial/Sanjiv-Nanda.jpg') }}"
                                        alt="Sanjiv Nanda - Director, Smarthead Consulting" loading="lazy">
                                </div>
                                <div class="client-info">
                                    <h3 class="client-name">Sanjiv Nanda</h3>
                                    <p class="client-position">Director, Smarthead Consulting</p>
                                    <div class="client-stars">
                                        <span class="star">★</span><span class="star">★</span><span
                                            class="star">★</span><span class="star">★</span><span
                                            class="star">★</span>
                                    </div>
                                </div>
                            </div>
                            <div class="divider"></div>
                            <p class="clutch-testimonial-text">
                                I, Sanjiv Nanda, Director of Smarthead Consulting wish to record my appreciation and
                                acknowledgment, for Mrs. Mansi Rana, Director of Clicknix IT Services. Her company has
                                given excellent services to our clients in the sphere of making websites for our Real Estate
                                Clients and Defence Sector Clients in record time and at very reasonable costs.
                            </p>
                        </article>

                        <!-- Testimonial 2 -->
                        <article class="clutch-testimonial-card" data-aos="fade-up" data-aos-duration="1000">
                            <div class="client-header">
                                <div class="client-avatar">
                                    <img src="{{ asset('assets/images/testimonial/1534831325RAY.jpg') }}"
                                        alt="Ray Adams - MD, Alliant Web" loading="lazy">
                                </div>
                                <div class="client-info">
                                    <h3 class="client-name">Ray Adams</h3>
                                    <p class="client-position">MD, Alliant Web</p>
                                    <div class="client-stars">
                                        <span class="star">★</span><span class="star">★</span><span
                                            class="star">★</span><span class="star">★</span><span
                                            class="star">★</span>
                                    </div>
                                </div>
                            </div>
                            <div class="divider"></div>
                            <p class="clutch-testimonial-text">
                                Thank you for a great experience in working on this project to a successful completion. Your
                                pricing matched the value we received. The site is beautiful and functional and has already
                                received response from those looking for our services.
                            </p>
                        </article>

                        <!-- Testimonial 3 -->
                        <article class="clutch-testimonial-card" data-aos="fade-up" data-aos-duration="1000">
                            <div class="client-header">
                                <div class="client-avatar">
                                    <img src="{{ asset('assets/images/testimonial/1534830787jarred-and-kris.png') }}"
                                        alt="Kristin & Jared - Clients, Digital Marketing" loading="lazy">
                                </div>
                                <div class="client-info">
                                    <h3 class="client-name">Kristin & Jared</h3>
                                    <p class="client-position">Clients, Digital Marketing</p>
                                    <div class="client-stars">
                                        <span class="star">★</span><span class="star">★</span><span
                                            class="star">★</span><span class="star">★</span><span
                                            class="star">★</span>
                                    </div>
                                </div>
                            </div>
                            <div class="divider"></div>
                            <p class="clutch-testimonial-text">
                                Our experience with Clicknix has been incredible - they have surpassed expectations with
                                great quality, whether that is design work, SEO work and development work. Their hard work,
                                dedication and commitment to delivering exceptional quality have really surpassed our
                                expectations.
                            </p>
                        </article>

                        <!-- Repeat same pattern for remaining testimonials (add loading="lazy" for all images) -->

                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ================= Blog Articles SECTION ================= -->
    <section class="blog-section" role="region" aria-label="Read Next Blog Articles">
        <div class="container">
            <h2 class="section-title ani-heading" data-aos="fade-up" data-aos-duration="1000">OUR BLOG</h2>
            <div class="row justify-content-center">

                <!-- Blog Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <article class="blog-card" itemscope itemtype="https://schema.org/BlogPosting" data-aos="fade-up"
                        data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="{{ asset('assets/images/Digital-Marketing-Strategy-For-2025.png') }}"
                                alt="Digital Marketing Strategy for 2026" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                Digital Marketing Strategy for 2026
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2025-10-31" itemprop="datePublished">Published on December 17th,
                                    2025</time>
                            </p>
                            <a href="https://www.clicknix.in/blog/digital-marketing-strategy-website/" class="theme-btn"
                                itemprop="url">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right"></i></div>
                                </div>
                                <span class="btn-text">Read More</span>
                            </a>
                        </div>
                    </article>
                </div>

                <!-- Blog Card 2 -->
                <div class="col-lg-4 col-md-6">
                    <article class="blog-card" itemscope itemtype="https://schema.org/BlogPosting" data-aos="fade-up"
                        data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="{{ asset('assets/images/Digital-Marketing-Company-1.jpg') }}"
                                alt="Top Digital Marketing Companies in India 2026" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                Top Digital Marketing Companies in India 2026
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2025-01-23" itemprop="datePublished">December 22nd, 2025</time>
                            </p>
                            <a href="https://www.clicknix.in/blog/top-lists-of-digital-marketing-companies-agencies/"
                                class="theme-btn" itemprop="url">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right"></i></div>
                                </div>
                                <span class="btn-text">Read More</span>
                            </a>
                        </div>
                    </article>
                </div>

                <!-- Blog Card 3 -->
                <div class="col-lg-4 col-md-6">
                    <article class="blog-card" itemscope itemtype="https://schema.org/BlogPosting" data-aos="fade-up"
                        data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="{{ asset('assets/images/Digital-Marketing-for-Higher-Education.png') }}"
                                alt="Future of SEO with AI Analysis" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                Digital Marketing for Higher Education
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2024-01-15" itemprop="datePublished">Published on November 5th,
                                    2024</time>
                            </p>
                            <a href="https://www.clicknix.in/blog/digital-marketing-for-higher-education/"
                                class="theme-btn" itemprop="url">
                                <div class="arrow-circle">
                                    <div class="arrow"><i class="fas fa-arrow-right"></i></div>
                                </div>
                                <span class="btn-text">Read More</span>
                            </a>
                        </div>
                    </article>
                </div>

            </div>
        </div>
    </section>

    <!-- ================= CONTACT SECTION ================= -->
    <section class="contact-section" role="region" aria-label="Contact Clicknix">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">Let's talk about you</h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-duration="1000">Our team looks forward to
                    hearing from you and these details will help us to get back</p>
            </div>
            <div class="contact-wrapper">
                <!-- Expert Card - Left Side -->
                <div class="expert-card" role="complementary" aria-label="Talk to our Experts" data-aos="fade-up"
                    data-aos-duration="1000">
                    <div class="expert-avatars">
                        <div class="avatar">
                            <img src="{{ asset('assets/images/vector/gray-male-head-placeholder-vector-23804676.avif') }}"
                                alt="Expert 1" loading="lazy">
                        </div>
                        <div class="avatar">
                            <img src="{{ asset('assets/images/vector/gray-male-head-placeholder-vector-23804676.avif') }}"
                                alt="Expert 2" loading="lazy">
                        </div>
                    </div>
                    <h3 class="expert-title" data-aos="fade-up" data-aos-duration="1000">Talk to our experts</h3>
                    <p class="expert-description" data-aos="fade-up" data-aos-duration="1000">
                        Get expert guidance to build the right strategy for your online business growth.
                    </p>
                    <div class="action-buttons" data-aos="fade-up" data-aos-duration="1000">
                        <a href="https://www.clicknix.in/book-a-call.html" class="schedule-btn" role="button"
                            aria-label="Schedule a Call">
                            Schedule a call
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <div class="contact-icons" data-aos="fade-up" data-aos-duration="1000">
                            <!-- <a href="https://clutch.co/profile/ez-rankings" class="icon-btn clutch" target="_blank" title="Clutch" aria-label="Visit Clicknix on Clutch">
                                 <i class="fas fa-grip-vertical" aria-hidden="true"></i>
                              </a> -->
                            <a href="https://wa.me/919560133711" class="icon-btn whatsapp" target="_blank"
                                title="WhatsApp" aria-label="Contact on WhatsApp">
                                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                    <div class="call-us-section" data-aos="fade-up" data-aos-duration="1000">
                        <div class="call-label">
                            <i class="fas fa-phone-alt" aria-hidden="true"></i>
                            <span>Call us at:</span>
                        </div>
                        <div class="phone-numbers">
                            <div class="phone-item">
                                <span>🇮🇳</span>
                                <span><a href="tel:+91-9560133711">+91-8377987919</a></span>
                            </div>
                            <!-- <div class="phone-item">
                                    <span>🇺🇸</span>
                                    <span><a href="tel:+1-855-763-0320">+1-855-763-0320</a></span>
                                </div> -->
                        </div>
                    </div>
                </div>
                <!-- Contact Form - Right Side -->
                <div class="form-wrapper" role="form" aria-label="Contact Form">
                    <form method="post" action="{{ route('enquiry.budge_save') }}">
                        @csrf
                        <div class="form-row" data-aos="fade-up" data-aos-duration="1000">
                            <div class="form-group">
                                <label for="fullName" class="sr-only">Full Name*</label>
                                <input type="text" name="name" class="form-input" placeholder="Full Name*"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="email" class="sr-only">Email ID*</label>
                                <input type="email"name="email" class="form-input" placeholder="Email ID*" required>
                            </div>
                        </div>
                        <div class="form-row" data-aos="fade-up" data-aos-duration="1000">
                            <div class="form-group">
                                <label for="phone" class="sr-only">Phone No*</label>
                                <input type="tel" name="phone" class="form-input" placeholder="Phone No*"
                                    required="" pattern=".{9,14}" maxlength="15">
                            </div>
                            <div class="form-group">
                                <label for="budget" class="sr-only">Budget</label>
                                <select name="budget" class="form-select" required>
                                    <option value="">Budget (select a range)</option>
                                    <option value="1000">$500 - $1,000</option>
                                    <option value="5000">$1,000 - $5,000</option>
                                    <option value="10000">$5,000 - $10,000</option>
                                    <option value="25000">$10,000 - $25,000</option>
                                    <option value="30000">$25,000+</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group full-width" data-aos="fade-up" data-aos-duration="1000">
                            <label for="message" class="sr-only">Your Message</label>
                            <textarea name="message" class="form-textarea" placeholder="Write Your Message" rows="4"></textarea>
                        </div>
                        <div class="submit-row" data-aos="fade-up" data-aos-duration="1000">
                            <!-- <input type="hidden" name="form_title" value="Become Our Reseller Partner"> -->
                            <!-- <input type="hidden" name="current_page_url" value="https://www.clicknix.in/">
                                <input type="hidden" name="ez_key" value="vwizwyMJh0Hh2KGyBgZscPnoobaeic6"> -->
                            <input type="submit" class="submit-btn" value="Submit">
                            <div class="email-info" data-aos="fade-up" data-aos-duration="1000">
                                Or directly email us at<br>
                                <a href="mailto:contactus@clicksy.com" class="email-link">info@clicknix.in</a>
                            </div>
                        </div>
                        {{-- <div class="job-info" data-aos="fade-up" data-aos-duration="1000">
                            <i class="fas fa-circle" style="font-size: 6px; vertical-align: middle;"
                                aria-hidden="true"></i>
                            For Job Opportunities: <a href="mailto:job@clicknix.in"
                                class="job-link">jobs@clicknix.in</a>, or visit our <a
                                href="https://www.clicknix.in/career.html" class="job-link">careers page</a>
                        </div> --}}
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
