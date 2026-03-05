@extends('frontnd.layout.app')

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/brand-managment-services.css') }}">
    </div>
    <main class="inner-page-title ">
        <div class="breadcrumb-top">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="left">
                            <ul itemscope="" itemtype="https://schema.org/BreadcrumbList">
                                <li style="display:inline" itemprop="itemListElement" itemscope=""
                                    itemtype="https://schema.org/ListItem">
                                    <a href="{{ route('home.index') }}" itemprop="item"><span itemprop="name">Home</span></a>
                                    <meta itemprop="position" content="1">
                                </li>
                                <li style="display:inline" itemprop="itemListElement" itemscope=""
                                    itemtype="https://schema.org/ListItem">
                                    <i class="fa fa-angle-right" aria-hidden="true"></i>
                                    <a href="https://www.ezrankings.com/logo-design-services.html" itemprop="item"><span
                                            itemprop="name">Brand Management</span></a>
                                    <meta itemprop="position" content="2">
                                </li>
                            </ul>
                        </div>
                        <h2 style="margin:0;">Brand Management</h2>
                        <p>We offer brand management services that help businesses build and maintain a strong
                            brand presence. As a trusted brand management company in India, we develop strategies
                            that improve visibility, strengthen customer trust, and support long-term business growth.
                        </p>
                        <div class="inner-banner-btn">
                            <a href="javascript:void(0)" class="btn btn-info form-togle">Let’s Talk</a>
                        </div>
                    </div>
                </div>
            </div>
    </main>
    <!-- Page About Start -->
    <section class="page-about-wrapper">
        <div class="container">
            <div class="section-title-wrap">
                <h1 class="pb30">Brand Management Services That Build Trust and Recognition
                </h1>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <p>Strong brand management helps businesses create a clear brand identity, build customer
                        trust, and stand out in a competitive market. Studies show that over 80% of consumers are
                        unlikely to engage with or buy from brands they do not trust, which makes consistent brand
                        management essential for long-term success.
                    </p>
                    <p>At Clicknix, we bring 16+ years of experience in helping businesses manage and grow
                        their brand presence across digital and offline channels. Our brand management services
                        focus on creating the right brand strategy, maintaining a consistent brand voice, and
                        ensuring your brand is represented clearly at every customer touchpoint.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="about-img-wrap developmet-wrapp">
                        <div class="video-wrap">
                            <img src="https://www.ezrankings.com/assets/images/Brand-Management-Services.png" width="444px"
                                height="465px" alt="Brand Management Services">
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="about-content-wrap">
                        <p>We work closely with businesses to understand their target audience, market position, and
                            business goals. From brand strategy development and brand voice management to market
                            analysis and visual identity alignment, we ensure every element supports brand recognition
                            and customer loyalty.
                        </p>
                        <p>With a structured and practical approach, Clicknix helps brands build trust, improve
                            visibility, and achieve steady growth.</p>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="custom-section">
        <div class="container">
            <!-- Section Header -->
            <div class="section-header">
                <h2 class="section-title">End-to-End Brand Management Solutions</h2>
                <p class="section-subtitle">We help businesses build trust, manage responses, and protect their brand
                    reputation through focused and reliable brand management services.</p>
            </div>

            <!-- Services Label -->


            <!-- Tab Navigation -->
            <div class="tab-navigation">
                <button class="tab-button active" data-tab="response-management">
                    <i class="fas fa-comments"></i>
                    Response Management
                </button>
                <button class="tab-button" data-tab="reputation-management">
                    <i class="fas fa-shield-alt"></i>
                    Online Reputation Management
                </button>
            </div>

            <!-- Tab Content: Response Management -->
            <div class="tab-content-wrapper response-management active" id="response-management">
                <div class="content-card">
                    <div class="content-wrapper">
                        <div class="content-left">
                            <div class="content-header">
                                <div class="content-icon">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <h3 class="content-title">Response Management</h3>
                            </div>

                            <p class="content-description">
                                Response management ensures your brand communicates clearly and professionally across online
                                platforms. Timely replies to reviews, comments, and queries help build trust and show
                                customers that their feedback matters.
                            </p>

                            <div class="content-details">
                                <p>
                                    At Clicknix, we manage customer interactions across platforms like Google Business
                                    Profile, social media, and review sites, ensuring responses stay consistent with your
                                    brand voice. This helps improve customer satisfaction, strengthen credibility, and
                                    minimise the impact of negative feedback.
                                </p>
                            </div>

                            <div class="content-footer">
                                <a href="https://www.ezrankings.com/contact-us.html" class="cta-button btn-primary-custom">
                                    Get Response Help
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="content-right">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800&h=600&fit=crop"
                                alt="Response Management" class="content-image">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content: Online Reputation Management -->
            <div class="tab-content-wrapper reputation-management" id="reputation-management">
                <div class="content-card">
                    <div class="content-wrapper">
                        <div class="content-left">
                            <div class="content-header">
                                <div class="content-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <h3 class="content-title">Online Reputation Management</h3>
                            </div>

                            <p class="content-description">
                                Online reputation management focuses on how your brand is perceived across digital
                                platforms. Managing reviews, ratings, and brand mentions helps businesses maintain
                                credibility and build customer trust.
                            </p>

                            <div class="content-details">
                                <p>
                                    Our online reputation management services include monitoring brand mentions, managing
                                    customer reviews, improving brand sentiment, and promoting positive brand content. With
                                    16+ years of digital experience, we help businesses protect their brand image and
                                    maintain a strong presence.
                                </p>
                            </div>

                            <div class="content-footer">
                                <div class="experience-badge">
                                    <i class="fas fa-award"></i>
                                    16+ Years of Digital Experience
                                </div>
                                <a href="https://www.ezrankings.com/online-reputation-management-services.html"
                                    class="cta-button btn-secondary-custom">
                                    Protect Reputation
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="content-right">
                            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800&h=600&fit=crop"
                                alt="Online Reputation Management" class="content-image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="seo-reseller-partner-form show" style="background:#0b559b;">
        <div class="container" bis_skin_checked="1">
            <div class="row" bis_skin_checked="1">
                <div class="col-md-12" bis_skin_checked="1">


                    <h2>Let’s Turn Brand Trust Into Business Growth</h2>
                    <p>Submit the form below to get started with result-focused brand management services.
                    </p>


                </div>
            </div>
            <div class="form" bis_skin_checked="1">
                <form class="form row" method="post" action="{{route('enquiry.brand_enquiry')}}">
                    @csrf
                    <div class="col-md-3 form-group" bis_skin_checked="1">
                        <input type="text" placeholder="Name" name="name" class="form-control effect-8"
                            required="">
                    </div>
                    <div class="col-md-3 form-group" bis_skin_checked="1">
                        <input type="email" placeholder="Email" name="email" class="form-control effect-8"
                            required="">
                    </div>
                    <div class="col-md-2 form-group" bis_skin_checked="1">
                        <input type="tel" placeholder="Phone" name="phone" class="form-control effect-8"
                            required="" pattern=".{9,14}" maxlength="15">
                    </div>

                    <div class="col-md-2 form-group" bis_skin_checked="1">
                        <input type="text" placeholder="website_link" name="website_link" class="form-control effect-8"
                            required="">
                    </div>

                    <div class="col-md-2 form-group" bis_skin_checked="1">
                        <input type="hidden" name="message" value="Brand Management Services">
                        <!-- <input type="hidden" name="current_page_url"
                            value="https://www.ezrankings.com/brand-management-services.htmlbrand-management-services.html"> -->
                        <input type="submit" class="btn btn-info submitbtn" value="submit">
                        <!-- <input type="hidden" name="ez_key" value="vwizwyMJh0Hh2KGyBgZscPnoobaeic6"> -->
                    </div>
                    <span class="msg text-center"></span>
                </form>
            </div>
        </div>
    </section>
    <!-- End -->
    <section class="logo-more-service-wrapper show">
        <div class="container">
            <!-- Why Businesses Invest in Brand Management -->
            <!-- Why Businesses Invest in Brand Management -->
            <div class="section-header mt-5">
                <h2 class="section-title">Why Businesses Invest in Brand Management</h2>
                <p class="section-subtitle">
                    Businesses invest in brand management to build credibility, maintain a consistent brand image,
                    and create lasting customer trust. Here’s how it benefits your business.
                </p>
            </div>

            <div class="row g-4">

                <!-- Trust and Customer Loyalty -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 1l9 4v6c0 5-3.8 9.7-9 11-5.2-1.3-9-6-9-11V5l9-4z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Trust and Customer Loyalty</h3>
                        <p class="service-description">
                            We help brands earn customer trust and loyalty through well-managed communication and
                            positive brand experiences across all channels.
                        </p>
                    </div>
                </div>

                <!-- Improve Brand Recognition -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 3h18v4H3V3zm0 7h12v4H3v-4zm0 7h18v4H3v-4z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Improve Brand Recognition</h3>
                        <p class="service-description">
                            We help brands increase recognition by maintaining a clear and consistent presence
                            across digital platforms and customer touchpoints.
                        </p>
                    </div>
                </div>

                <!-- Protects Brand Reputation -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Protects Brand Reputation</h3>
                        <p class="service-description">
                            We support businesses in safeguarding their brand image by actively managing feedback,
                            reviews, and online conversations.
                        </p>
                    </div>
                </div>

                <!-- Consistent Brand Messaging -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 4h16v2H4V4zm0 7h16v2H4v-2zm0 7h10v2H4v-2z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Consistent Brand Messaging</h3>
                        <p class="service-description">
                            We ensure your brand message remains consistent across all channels, helping customers
                            clearly understand and remember your brand.
                        </p>
                    </div>
                </div>

                <!-- Long-Term Brand Value -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M3 17l6-6 4 4 7-7v4h2V4h-8v2h4l-5 5-4-4-8 8z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Long-Term Brand Value</h3>
                        <p class="service-description">
                            We focus on building brand strategies that support sustained growth, credibility,
                            and lasting value over time.
                        </p>
                    </div>
                </div>

                <!-- Supports Revenue Growth -->
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        <div class="icon-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2l4 4h-3v6h-2V6H8l4-4zm-7 14h14v6H5v-6z" />
                            </svg>
                        </div>
                        <h3 class="service-title">Supports Revenue Growth</h3>
                        <p class="service-description">
                            We help businesses support revenue growth by strengthening brand trust, improving
                            visibility, and influencing customer decision-making.
                        </p>
                    </div>
                </div>

            </div>


        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.custom-section .tab-button');
            const tabContents = document.querySelectorAll('.custom-section .tab-content-wrapper');

            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetTab = this.getAttribute('data-tab');

                    // Remove active class from all buttons and contents
                    tabButtons.forEach(btn => btn.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked button and corresponding content
                    this.classList.add('active');
                    document.getElementById(targetTab).classList.add('active');
                });
            });
        });
    </script>
@endsection
