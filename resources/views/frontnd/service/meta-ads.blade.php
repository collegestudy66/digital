@extends('frontnd.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/meta-ads.css') }}">
    <main class="inner-page-title ">
        <div class="breadcrumb-top">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left">
                            <ul itemscope="" itemtype="https://schema.org/BreadcrumbList">
                                <li style="display:inline" itemprop="itemListElement" itemscope=""
                                    itemtype="https://schema.org/ListItem">
                                    <a href="{{ route('home.index') }}" itemprop="item"><span
                                            itemprop="name">Home</span></a>
                                    <meta itemprop="position" content="1">
                                </li>
                                <li style="display:inline" itemprop="itemListElement" itemscope=""
                                    itemtype="https://schema.org/ListItem">
                                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                                    <a href="https://www.ezrankings.com/logo-design-services.html" itemprop="item"><span
                                            itemprop="name">Meta Ads Agency</span></a>
                                    <meta itemprop="position" content="2">
                                </li>
                            </ul>
                        </div>
                        <h2 style="margin:0;">Meta Ads Agency</h2>
                        <p>Clicknix helps businesses drive growth through result-focused Meta Ads services. As a
                            trusted Meta Ads agency, we focus on generating quality leads, conversions, and

                            measurable ROI.
                        </p>
                        <div class="inner-banner-btn">
                            <a href="javascript:void(0)" class="btn btn-info form-togle">Start Meta Ads Campaign</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Page About Start -->
    <section class="page-about-wrapper show">
        <div class="container">
            <div class="section-title-wrap">
                <h1 class="pb30">Elevate Your Reach with Expert Meta Ads Management
                </h1>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <p>Clients often struggle with inefficient ad spend, poor audience targeting, and constantly
                        changing algorithms on Meta platforms like Facebook, Instagram, and Messenger. These
                        challenges often lead to low conversions, wasted budgets, and missed sales opportunities.
                        Without the right strategy, Meta Ads can quickly become expensive without delivering
                        meaningful results.
                    </p>
                    <p>Clicknix is the best Meta Ads agency with over 16+ years of experience delivering high-
                        impact Meta Ads services for businesses across industries. As a Meta-certified team, we
                        create precision-focused ad campaigns designed to generate quality leads, improve
                        conversions, and maximize return on ad spend. Our experts combine audience intelligence,
                        AI-driven targeting, and compelling ad creatives to ensure your ads reach the right users at
                        the right time. With a 92% client retention rate, we’ve helped brands achieve 2X–5X growth
                        in sales and 40%–300% increase in qualified leads through performance-focused Meta
                        advertising.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="about-img-wrap developmet-wrapp">
                        <div class="video-wrap">
                            <img src="https://www.ezrankings.com/assets/images/Meta-Ads-Agency.png" width="444px"
                                height="465px" alt="Meta-Ads-Agency">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="about-content-wrap">
                        <p>Our Meta Ads services are designed to solve real advertising challenges through in-depth
                            account audits, precise audience research, and funnel-based campaign structures. Instead
                            of using fixed templates, we build campaigns around your business goals, budget, and
                            growth objectives. Using real-time data, advanced analytics, and AI-powered insights, we
                            continuously refine targeting, creatives, and bidding strategies to reduce wasted spend and
                            improve results. With Clicknix as your Meta Ads agency, your ad budget works smarter,
                            drives stronger conversions, and delivers consistent, scalable growth.
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="ls-result empowering-sec bg-gray show">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title-wrap pb30">
                        <h2>Results That Define Our Meta Ads Performance</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Card 1 -->
                <div class="col-md-3">
                    <div class="empowering-card">
                        <div class="icon">
                            <!-- Revenue Growth SVG -->
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M3 17l6-6 4 4 7-7"></path>
                                <path d="M14 4h7v7"></path>
                            </svg>
                        </div>
                        <div class="empowering-content">
                            <p>Revenue Growth Achieved</p>
                            <h3>2X – 5X</h3>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-3">
                    <div class="empowering-card">
                        <div class="icon">
                            <!-- Leads Growth SVG -->
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5"></path>
                                <circle cx="8" cy="7" r="4"></circle>
                                <path d="M20 8v6"></path>
                                <path d="M23 11h-6"></path>
                            </svg>
                        </div>
                        <div class="empowering-content">
                            <p>Increase in Qualified Leads</p>
                            <h3>40% – 300%</h3>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-3">
                    <div class="empowering-card">
                        <div class="icon">
                            <!-- ROAS SVG -->
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                        </div>
                        <div class="empowering-content">
                            <p>Return on Ad Spend (ROAS)</p>
                            <h3>3X – 8X</h3>
                        </div>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-3">
                    <div class="empowering-card">
                        <div class="icon">
                            <!-- Cost Reduction SVG -->
                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M12 1v22"></path>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="empowering-content">
                            <p>Lower Cost per Lead</p>
                            <h3>20% – 60%</h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- End -->
    <section class="seo-reseller-partner-form" style="background:#0b559b;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">


                    <h2>Let’s Build High-Performing Meta Ads Campaigns</h2>
                    <p>Partner with us to drive conversions, maximise ROI, and scale your business with precision.
                    </p>


                </div>
            </div>
            <div class="form">
                <form class="form row" method="post" action="{{route('enquiry.meta_enquiry')}}">
                    @csrf
                    <div class="col-md-3 form-group">
                        <input type="text" placeholder="Name" name="name" class="form-control effect-8"
                            required="" maxlength="75">
                    </div>
                    <div class="col-md-3 form-group">
                        <input type="email" placeholder="Email" name="email" class="form-control effect-8"
                            required="" maxlength="100">
                    </div>
                    <div class="col-md-2 form-group">
                        <input type="tel" placeholder="Phone" name="phone" class="form-control effect-8"
                            required="" pattern=".{9,14}" maxlength="15">
                    </div>

                    <div class="col-md-2 form-group">
                        <input type="tel" placeholder="Website" name="website_link" class="form-control effect-8"
                            required="">
                    </div>

                    <div class="col-md-2 form-group">
                        <input type="hidden" name="message" value="Meta Ads Agency">
                        {{-- <input type="hidden" name="current_page_url"
                            value="https://www.ezrankings.com/meta-ads-agency.htmlmeta-ads-agency.html"> --}}
                        <input type="submit" class="btn btn-info submitbtn" value="submit">
                        {{-- <input type="hidden" name="ez_key" value="vwizwyMJh0Hh2KGyBgZscPnoobaeic6"> --}}
                    </div>
                    <span class="msg text-center"></span>
                </form>
            </div>
        </div>
    </section>
    <section class="meta-ads-service-wrapper">
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>

        <div class="container">
            <div class="row ">
                <!-- Left Side: Heading and Description -->
                <div class="col-lg-5 col-md-12 mb-5 mb-lg-0">
                    <div class="section-header">
                        <span class="section-tag">Why Choose Us</span>
                        <h2 class="section-title">Why Choose Clicknix for Meta Ads Services?</h2>
                        <p class="section-description">
                            Selecting the right Meta Ads partner plays a crucial role in how effectively your advertising
                            budget performs. At Clicknix - best Meta Ads Agency, we focus on building result-driven Meta
                            Ads strategies that align with your business goals, audience behaviour, and growth objectives.
                        </p>
                        <p class="section-description">
                            We work as an extension of your team, providing clarity, consistency, and accountability
                            throughout the campaign lifecycle. With a strong focus on performance, transparency, and
                            scalability, Clicknix helps businesses run Meta Ads campaigns with confidence and long-term
                            impact.
                        </p>
                    </div>
                </div>

                <!-- Right Side: Service Cards -->
                <div class="col-lg-7 col-md-12">
                    <div class="services-grid">
                        <div class="row">
                            <!-- Service Card 1: Certified Expertise -->
                            <div class="col-md-6">
                                <div class="service-card">
                                    <div class="service-card-content">
                                        <div class="service-icon">
                                            <i class="fas fa-certificate"></i>
                                        </div>
                                        <h3 class="service-title">Certified Expertise</h3>
                                        <p class="service-description">
                                            Our Meta Ads specialists manage everything from campaign setup to optimisation
                                            and scaling with precision.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Service Card 2: AI-Powered Targeting -->
                            <div class="col-md-6">
                                <div class="service-card">
                                    <div class="service-card-content">
                                        <div class="service-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                </path>
                                                <path d="M2 17L12 22L22 17" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M2 12L12 17L22 12" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </div>
                                        <h3 class="service-title">AI-Powered Targeting</h3>
                                        <p class="service-description">
                                            Our AI-powered targeting uses precision audience segmentation to drive
                                            high-quality leads efficiently.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Service Card 3: Creative Campaigns -->
                            <div class="col-md-6">
                                <div class="service-card">
                                    <div class="service-card-content">
                                        <div class="service-icon">
                                            <i class="fas fa-palette"></i>
                                        </div>
                                        <h3 class="service-title">Creative Campaigns</h3>
                                        <p class="service-description">
                                            Our team designs compelling ad visuals and copy that drive clicks, conversions,
                                            and engagement.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Service Card 4: Full Transparency -->
                            <div class="col-md-6">
                                <div class="service-card">
                                    <div class="service-card-content">
                                        <div class="service-icon">
                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1 12C1 12 5 4 12 4C19 4 23 12 23 12C23 12 19 20 12 20C5 20 1 12 1 12Z"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <circle cx="12" cy="12" r="3" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                </circle>
                                            </svg>
                                        </div>
                                        <h3 class="service-title">Full Transparency</h3>
                                        <p class="service-description">
                                            You get clear performance insights with real-time reporting and ongoing campaign
                                            adjustments.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Service Card 5: Proven ROI -->
                            <div class="col-md-12">
                                <div class="service-card">
                                    <div class="service-card-content">
                                        <div class="service-icon">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                        <h3 class="service-title">Proven ROI</h3>
                                        <p class="service-description">
                                            Our performance-driven Meta Ads strategies have delivered up to <span
                                                class="highlight-number">8X</span> conversions across global campaigns.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="Trusted-Meta-Ads-Agency-Wrapper">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header-center">
                <h2 class="section-title-main">
                    Achieving Results: Trusted Meta Ads Agency
                </h2>

            </div>

            <!-- Case Studies Grid -->
            <div class="row">
                <!-- Ecommerce Card -->
                <div class="col-lg-6 col-md-12">
                    <div class="case-study-card">
                        <div class="card-image-section">
                            <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=800&amp;q=80"
                                alt="Ecommerce">
                            <div class="industry-badge">Ecommerce</div>
                        </div>
                        <div class="card-content-section">
                            <div class="service-tag-wrapper">
                                <span class="service-tag">Meta Ads</span>
                            </div>
                            <div class="metrics-wrapper">
                                <div class="metric-box">
                                    <span class="metric-label">Sales</span>
                                    <span class="metric-value">2X – 5X</span>
                                    <span class="metric-description">Growth</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-label">ROAS</span>
                                    <span class="metric-value">4X – 8X</span>
                                    <span class="metric-description">Returns</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fashion & Beauty Card -->
                <div class="col-lg-6 col-md-12">
                    <div class="case-study-card">
                        <div class="card-image-section">
                            <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=800&amp;q=80"
                                alt="Fashion &amp; Beauty">
                            <div class="industry-badge">Fashion &amp; Beauty</div>
                        </div>
                        <div class="card-content-section">
                            <div class="service-tag-wrapper">
                                <span class="service-tag">Meta Ads</span>
                            </div>
                            <div class="metrics-wrapper">
                                <div class="metric-box">
                                    <span class="metric-label">Leads</span>
                                    <span class="metric-value">120% – 300%</span>
                                    <span class="metric-description">Increase</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-label">ROAS</span>
                                    <span class="metric-value">3X – 6X</span>
                                    <span class="metric-description">Returns</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Real Estate Card -->
                <div class="col-lg-6 col-md-12">
                    <div class="case-study-card">
                        <div class="card-image-section">
                            <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&amp;q=80"
                                alt="Real Estate">
                            <div class="industry-badge">Real Estate</div>
                        </div>
                        <div class="card-content-section">
                            <div class="service-tag-wrapper">
                                <span class="service-tag">Meta Ads</span>
                            </div>
                            <div class="metrics-wrapper">
                                <div class="metric-box">
                                    <span class="metric-label">Qualified Leads</span>
                                    <span class="metric-value">150% – 350%</span>
                                    <span class="metric-description">Growth</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-label">Cost per Lead</span>
                                    <span class="metric-value">30% – 55%</span>
                                    <span class="metric-description">Reduced</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Healthcare & Wellness Card -->
                <div class="col-lg-6 col-md-12">
                    <div class="case-study-card">
                        <div class="card-image-section">
                            <img src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800&amp;q=80"
                                alt="Healthcare &amp; Wellness">
                            <div class="industry-badge">Healthcare &amp; Wellness</div>
                        </div>
                        <div class="card-content-section">
                            <div class="service-tag-wrapper">
                                <span class="service-tag">Meta Ads</span>
                            </div>
                            <div class="metrics-wrapper">
                                <div class="metric-box">
                                    <span class="metric-label">Appointments</span>
                                    <span class="metric-value">2X – 4X</span>
                                    <span class="metric-description">Growth</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-label">ROAS</span>
                                    <span class="metric-value">3X – 6X</span>
                                    <span class="metric-description">Returns</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="logo-design-process-wrapper show">
        <div class="container">

            <!-- Header -->
            <div class="logo-design-process-wrapper-header">
                <h2 class="logo-design-process-wrapper-title">
                    How Does Our Meta Ads Process Work?
                </h2>
                <p class="logo-design-process-wrapper-subtitle">
                    Our performance-focused process combines strategy, creativity, and data
                    to deliver high-impact Meta Ads results that drive real business growth.
                </p>
            </div>

            <!-- Timeline -->
            <div class="logo-design-process-wrapper-timeline">

                <!-- Step 1 -->
                <div class="logo-design-process-wrapper-step logo-design-process-wrapper-step-visible">
                    <div class="logo-design-process-wrapper-step-header">
                        <div class="logo-design-process-wrapper-step-number">
                            <span>01</span>
                        </div>
                        <div class="logo-design-process-wrapper-icon-container">
                            <div class="logo-design-process-wrapper-icon">
                                <!-- Strategy SVG -->
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M9 11l3 3L22 4"></path>
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="logo-design-process-wrapper-step-content">
                        <h3 class="logo-design-process-wrapper-step-title">
                            Requirements Gathering
                        </h3>
                        <p class="logo-design-process-wrapper-step-text">
                            We understand your business goals, budget, target audience, and
                            expectations to shape the right Meta Ads strategy.
                        </p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="logo-design-process-wrapper-step logo-design-process-wrapper-step-visible">
                    <div class="logo-design-process-wrapper-step-header">
                        <div class="logo-design-process-wrapper-step-number">
                            <span>02</span>
                        </div>
                        <div class="logo-design-process-wrapper-icon-container">
                            <div class="logo-design-process-wrapper-icon">
                                <!-- Research SVG -->
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="logo-design-process-wrapper-step-content">
                        <h3 class="logo-design-process-wrapper-step-title">
                            Audience &amp; Competitor Research
                        </h3>
                        <p class="logo-design-process-wrapper-step-text">
                            We analyse audience behaviour and competitor campaigns to identify
                            targeting gaps and high-conversion opportunities.
                        </p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="logo-design-process-wrapper-step logo-design-process-wrapper-step-visible">
                    <div class="logo-design-process-wrapper-step-header">
                        <div class="logo-design-process-wrapper-step-number">
                            <span>03</span>
                        </div>
                        <div class="logo-design-process-wrapper-icon-container">
                            <div class="logo-design-process-wrapper-icon">
                                <!-- Ads Creation SVG -->
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="14" rx="2"></rect>
                                    <path d="M7 21h10"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="logo-design-process-wrapper-step-content">
                        <h3 class="logo-design-process-wrapper-step-title">
                            Ad Creation &amp; Launch
                        </h3>
                        <p class="logo-design-process-wrapper-step-text">
                            We design compelling ad creatives and launch structured campaigns
                            focused on engagement, leads, and conversions.
                        </p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="logo-design-process-wrapper-step logo-design-process-wrapper-step-visible">
                    <div class="logo-design-process-wrapper-step-header">
                        <div class="logo-design-process-wrapper-step-number">
                            <span>04</span>
                        </div>
                        <div class="logo-design-process-wrapper-icon-container">
                            <div class="logo-design-process-wrapper-icon">
                                <!-- Optimization SVG -->
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M3 17l6-6 4 4 7-7"></path>
                                    <path d="M14 4h7v7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="logo-design-process-wrapper-step-content">
                        <h3 class="logo-design-process-wrapper-step-title">
                            Optimization &amp; Performance Tracking
                        </h3>
                        <p class="logo-design-process-wrapper-step-text">
                            We continuously monitor performance, optimise ads, and refine
                            targeting to improve ROI and scale results.
                        </p>
                    </div>
                </div>

            </div>

            <!-- CTA -->
            <div class="logo-design-process-wrapper-cta">
                <div class="logo-design-process-wrapper-cta-content">
                    <h3 class="logo-design-process-wrapper-cta-title">
                        Ready to Scale Your Business with Meta Ads?
                    </h3>
                    <p class="logo-design-process-wrapper-cta-subtitle">
                        Let’s build high-performing campaigns that deliver measurable growth.
                    </p>
                </div>
                <a href="#" class="logo-design-process-wrapper-btn">
                    <span>Start Your Campaign</span>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>

        </div>
    </section>
    <section class="Meta-Ads-Plans-Wrapper">
        <div class="container">
            <!-- Plans Header -->
            <div class="plans-header">
                <h2 class="plans-title">
                    Our <span>Meta Ads Plans</span>
                </h2>
                <p class="plans-subtitle">
                    We offer flexible Meta ads plan plans designed to support your business goals and drive consistent
                    growth.
                </p>
            </div>

            <!-- Pricing Cards -->
            <div class="row pricing-cards-container">
                <!-- Basic Plan -->
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card">
                        <h3 class="plan-name">Basic</h3>
                        <div class="plan-price">
                            <span class="plan-price-currency">$</span>1,000
                        </div>
                        <p class="plan-period">/month + ad spend</p>

                        <ul class="plan-features">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>1 campaign</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Basic targeting</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Monthly report</span>
                            </li>
                        </ul>

                        <button class="plan-cta-btn"
                            onclick="window.location.href='https://www.ezrankings.com/contact-us.html'">Get
                            Started</button>
                    </div>
                </div>

                <!-- Growth Plan (Featured) -->
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card featured">
                        <span class="popular-badge">Most Popular</span>
                        <h3 class="plan-name">Growth</h3>
                        <div class="plan-price">
                            <span class="plan-price-currency">$</span>2,500
                        </div>
                        <p class="plan-period">/month + ad spend</p>

                        <ul class="plan-features">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>3 campaigns</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>A/B testing</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>AI optimization</span>
                            </li>
                        </ul>

                        <button class="plan-cta-btn"
                            onclick="window.location.href='https://www.ezrankings.com/contact-us.html'">Get
                            Started</button>
                    </div>
                </div>

                <!-- Premium Plan -->
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card">
                        <h3 class="plan-name">Premium</h3>
                        <div class="plan-price">
                            <span class="plan-price-currency">$</span>4,000
                        </div>
                        <p class="plan-period">/month + ad spend</p>

                        <ul class="plan-features">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Full management</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Retargeting</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Custom creatives</span>
                            </li>
                        </ul>

                        <button class="plan-cta-btn"
                            onclick="window.location.href='https://www.ezrankings.com/contact-us.html'">Get
                            Started</button>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section">
                <a href="https://www.ezrankings.com/contact-us.htm" class="cta-main-btn">
                    Contact us for a free strategy session
                </a>
            </div>
        </div>
    </section>


    <!-- ================= Frequently Asked Questions SECTION ================= -->

    <section class="faq-section" role="region" aria-label="Frequently Asked Questions">
        <div class="container">

            <h2 class="section-title ani-heading aos-init" data-aos="fade-up" data-aos-duration="1000">
                FAQs (Frequently Asked Questions)
            </h2>

            <p class="section-subtitle aos-init" data-aos="fade-up" data-aos-duration="1000">
                Clear answers to help you understand our Meta ads services better.
            </p>

            <div class="faq-list row">

                <!-- LEFT COLUMN -->
                <div class="col-md-6">

                    <!-- FAQ 1 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq1">
                            <h3 class="faq-question">What is Meta Ads Services?</h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq1">
                            Meta Ads services involve planning, creating, managing, and optimising paid ad campaigns
                            across Meta platforms such as Facebook, Instagram, and Messenger. These services focus on
                            reaching the right audience, driving leads or sales, and improving return on ad spend
                            through targeted and data-driven advertising strategies.
                        </div>
                    </article>

                    <!-- FAQ 2 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq2">
                            <h3 class="faq-question">How Can Meta Ads Campaigns Help My Business?</h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq2">
                            Meta Ads campaigns help businesses increase visibility, generate quality leads,
                            and drive conversions faster. With precise targeting and creative ad formats,
                            Meta Ads allow you to reach users based on interests, behaviour, and intent,
                            helping turn ad spend into measurable business growth.
                        </div>
                    </article>

                    <!-- FAQ 3 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq3">
                            <h3 class="faq-question">How Long Does It Take to See Results from Meta Ads?</h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq3">
                            Meta Ads can start generating visibility and engagement within the first few days.
                            Meaningful results such as leads or conversions typically begin to appear within
                            2–4 weeks, once campaigns are tested, optimised, and refined based on performance data.
                        </div>
                    </article>

                </div>

                <!-- RIGHT COLUMN -->
                <div class="col-md-6">

                    <!-- FAQ 4 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq4">
                            <h3 class="faq-question">What Kind of Industries Have You Worked With?</h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq4">
                            Clicknix has managed Meta Ads campaigns for a wide range of industries,
                            including eCommerce, fashion and beauty, real estate, healthcare, fitness,
                            education, SaaS, and service-based businesses. Our strategies are customised
                            to fit each industry’s audience and goals.
                        </div>
                    </article>

                    <!-- FAQ 5 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq5">
                            <h3 class="faq-question">
                                How Much Does It Cost to Work with a Meta Ads Agency Like Clicknix?
                            </h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq5">
                            The cost depends on factors such as campaign goals, ad spend, competition,
                            and required level of optimisation. Meta Ads management typically starts
                            from a base monthly fee, with flexibility to scale based on your business
                            needs and budget.
                        </div>
                    </article>

                    <!-- FAQ 6 -->
                    <article class="faq-item aos-init" data-aos="fade-up" data-aos-duration="1000">
                        <div class="faq-header" aria-expanded="false" aria-controls="faq6">
                            <h3 class="faq-question">What Performance Indicator should I track</h3>
                            <div class="toggle-icon">+</div>
                        </div>
                        <div class="faq-answer" id="faq6">
                            We use various performance indicators based on your campaign objectives to
                            measure the success of Meta Ads campaigns. For awareness-focused campaigns,
                            we track reach, impressions, CPM, and engagement rate. For acquisition and
                            lead generation, we monitor CPA, CPL, conversions, and ROAS. In eCommerce
                            campaigns, metrics such as CTR, CPC, conversion rate, and purchase value
                            help measure sales impact and real business growth.
                        </div>
                    </article>

                </div>

            </div>
        </div>
    </section>




    <!-- ================= Blog Articles SECTION ================= -->
    <section class="blog-section" role="region" aria-label="Read Next Blog Articles">
        <div class="container">
            <h2 class="section-title ani-heading aos-init" data-aos="fade-up" data-aos-duration="1000">What to Read Next
            </h2>
            <div class="row justify-content-center">
                <!-- Blog Card 1 -->
                <div class="col-lg-4 col-md-6">
                    <article class="blog-card aos-init" itemscope="" itemtype="https://schema.org/BlogPosting"
                        data-aos="fade-up" data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="https://www.ezrankings.com/assets/images/Facebook-Advertising-Cost.png"
                                alt=" How Much Does Facebook Advertising Cost‌" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                How Much Does Facebook Advertising Cost
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2025-10-31" itemprop="datePublished">Published on January 17th, 2025
                                </time>
                            </p>
                            <a href="https://www.ezrankings.com/blog/facebook-advertising-cost/" class="theme-btn"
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
                    <article class="blog-card aos-init" itemscope="" itemtype="https://schema.org/BlogPosting"
                        data-aos="fade-up" data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="https://www.ezrankings.com/assets/images/build-an-impactful-social-media-marketing-strategy.jpg"
                                alt=" social-media-marketing-strategy" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                Social Media Marketing Strategy For 2026
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2025-01-23" itemprop="datePublished">Published on January 6th, 2026
                                </time>
                            </p>
                            <a href="https://www.ezrankings.com/blog/social-media-marketing-strategy/" class="theme-btn"
                                itemprop="url">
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
                    <article class="blog-card aos-init" itemscope="" itemtype="https://schema.org/BlogPosting"
                        data-aos="fade-up" data-aos-duration="1000">
                        <div class="blog-image">
                            <img src="https://www.ezrankings.com/assets/images/Social-Media-Optimization-Checklist-768x384.png"
                                alt="A Comprehensive Social Media Optimization Checklist" loading="lazy">
                            <div class="blog-overlay"></div>
                        </div>
                        <div class="card-body">
                            <h3 class="blog-title" itemprop="headline">
                                A Comprehensive Social Media Optimization Checklist
                            </h3>
                            <p class="blog-meta">
                                <time datetime="2025-01-23" itemprop="datePublished">Published on July 3rd, 2025 </time>
                            </p>
                            <a href="https://www.ezrankings.com/blog/how-to-design-with-localization-in-mind/"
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
    <!-- End -->
@endsection
