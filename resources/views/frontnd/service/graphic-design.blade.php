

@extends('frontnd.layout.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/graphic-design-services.css') }} ">
<main class="inner-page-title ">
   <div class="breadcrumb-top">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="left">
               <ul itemscope="" itemtype="https://schema.org/BreadcrumbList">
                  <li style="display:inline" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                     <a href="{{ route('home.index') }} " itemprop="item"><span itemprop="name">Home</span></a>
                     <meta itemprop="position" content="1">
                  </li>
                  <li style="display:inline" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                     <i class="fa fa-angle-right" aria-hidden="true"></i>
                     <a href="https://www.ezrankings.com/logo-design-services.html" itemprop="item"><span itemprop="name">Graphic Design Services</span></a>
                     <meta itemprop="position" content="2">
                  </li>
               </ul>
            </div>
            <h2 style="margin:0;">Graphic Design Services</h2>
            <p>We offer professional graphic design services that help businesses build a strong visual presence. As a trusted graphic design company in India, we design brochures, business cards, posters, social media creative, and digital graphics aligned with your brand goals.
            </p>
            <div class="inner-banner-btn">
               <a href="javascript:void(0)" class="btn btn-info form-togle">Let’s Talk</a>
            </div>
         </div>
      </div>
   </div>
</div></main>
<!-- Page About Start -->
<section class="page-about-wrapper show">
   <div class="container">
      <div class="section-title-wrap">
         <h1 class="pb30">Graphic Designing Company in India
         </h1>
      </div>
      <div class="row">
         <div class="col-md-8">
                        <p>As we know, strong visuals help businesses communicate clearly and build trust with their
            audience. At Clicknix, our graphic design services focus on creating meaningful visual
            and brand assets that support consistent communication across digital and offline platforms.
            Every design is created with a clear purpose to strengthen your brand presence and
            messaging.
            </p>
                        <p>As one of the best graphic design company in India with 16+ years of experience, we design
            a wide range of assets including business stationery such as business cards and
            letterheads, marketing materials like brochures and posters, billboards, social media
            creatives, and digital graphics. Our creative team ensures each design aligns with your
            brand identity, audience expectations, and business goals.
                        </p>
         </div>
         <div class="col-md-4">
            <div class="about-img-wrap developmet-wrapp">
               <div class="video-wrap">
                  <img src="https://www.ezrankings.com/assets/images/Graphic-Design-Services.png" width="444px" height="465px" alt="Graphic Design Services">
               </div>
            </div>
         </div>
         <div class="col-md-12">
            <div class="about-content-wrap">
                            <p>Good graphic design helps businesses create a strong visual impression, improve
                engagement, and maintain a professional brand image wherever they appear. Whether you
                need business stationery, marketing creatives, or digital visuals, Clicknix delivers
                designs that offer clarity, consistency, and long-term value for your brand.
                            </p>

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


            <h2>Let’s Design Visuals That Represent Your Brand</h2>
            <p>Submit the form below to start your journey with high-quality graphic design solutions.
            </p>


      </div>
    </div>
    <div class="form">
      <form class="form row" method="post" action="{{route('enquiry.graphic_enquiry')}}">
        @csrf
        <div class="col-md-3 form-group">
          <input type="text" placeholder="Name" name="name" class="form-control effect-8" required="">
        </div>
        <div class="col-md-3 form-group">
          <input type="email" placeholder="Email" name="email" class="form-control effect-8" required="">
        </div>
        <div class="col-md-2 form-group">
          <input type="tel" placeholder="Phone" name="phone" class="form-control effect-8" required="" pattern=".{9,14}" maxlength="15">
        </div>

        <div class="col-md-2 form-group">
          <input type="text" placeholder="Website link" name="website_link" class="form-control effect-8" required="">
        </div>

        <div class="col-md-2 form-group">
          <input type="hidden" name="message" value="Graphic Desig Services">
          {{-- <input type="hidden" name="current_page_url" value="https://www.ezrankings.com/graphic-design-services.htmlgraphic-design-services.html"> --}}
          <input type="submit" class="btn btn-info submitbtn" value="submit">
          {{-- <input type="hidden" name="ez_key" value="vwizwyMJh0Hh2KGyBgZscPnoobaeic6"> --}}
        </div>
        <span class="msg text-center"></span>
      </form>
    </div>
  </div>
</section>

<section class="signup-with-ez">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="section-title-wrap pb30">
               <h2>Our Graphic Design Services Included</h2>
               <p class="text-center">
                  Below are some of the graphic design solutions we provide to support business branding
                  and marketing needs.
               </p>
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col-md-12">
            <div class="services-grid">

               <!-- Branding & Identity Design -->
               <div class="service-card">
                  <div class="card-header">
                     <i class="fas fa-palette"></i>
                     <h2>Branding &amp; Identity Design</h2>
                  </div>
                  <div class="card-content">
                     <ul>
                        <li>Logo design</li>
                        <li>Brand colours and typography</li>
                        <li>Brand guidelines</li>
                        <li>Visual identity assets</li>
                     </ul>
                  </div>
                  <div class="card-footer">
                     <a href="#" class="btn">Request a Design Quote</a>
                  </div>
               </div>

               <!-- Business Stationery Design -->
               <div class="service-card">
                  <div class="card-header">
                     <i class="fas fa-id-card"></i>
                     <h2>Business Stationery Design</h2>
                  </div>
                  <div class="card-content">
                     <ul>
                        <li>Business cards</li>
                        <li>Letterheads</li>
                        <li>Envelopes</li>
                        <li>Email signatures</li>
                        <li>Document and invoice templates</li>
                     </ul>
                  </div>
                  <div class="card-footer">
                     <a href="#" class="btn">Get Marketing Creatives</a>
                  </div>
               </div>

               <!-- Marketing & Promotional Design -->
               <div class="service-card">
                  <div class="card-header">
                     <i class="fas fa-bullhorn"></i>
                     <h2>Marketing &amp; Promotional Design</h2>
                  </div>
                  <div class="card-content">
                     <ul>
                        <li>Brochures</li>
                        <li>Flyers</li>
                        <li>Posters</li>
                        <li>Banners</li>
                        <li>Billboards</li>
                     </ul>
                  </div>
                  <div class="card-footer">
                     <a href="#" class="btn">Get Digital Creatives</a>
                  </div>
               </div>

               <!-- Digital & Social Media Design -->
               <div class="service-card">
                  <div class="card-header">
                     <i class="fas fa-share-alt"></i>
                     <h2>Digital &amp; Social Media Design</h2>
                  </div>
                  <div class="card-content">
                     <ul>
                        <li>Social media creatives</li>
                        <li>Website banners</li>
                        <li>Digital advertisements</li>
                        <li>Email marketing creatives</li>
                        <li>App and UI graphics</li>
                     </ul>
                  </div>
                  <div class="card-footer">
                     <a href="#" class="btn">Start Your Design Project</a>
                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>
</section>
<!-- Portfolio Section -->
    <section class="portfolio-section">
        <div class="container">
            <div class=" section-header">
                <h2 class=" section-title">Graphics Design Created By Our Expert</h2>
                <p class=" section-subtitle">
                  Below are some graphic design, our creative expert created for clients
                </p>
            </div>

            <!-- <div class=" filter-buttons">
                <button class=" filter-btn active" data-filter="all">All Projects</button>
                <button class=" filter-btn" data-filter="branding">Branding</button>
                <button class=" filter-btn" data-filter="web">Web Design</button>
                <button class=" filter-btn" data-filter="print">Print Design</button>
                <button class=" filter-btn" data-filter="social">Social Media</button>
            </div> -->

            <div class="row g-4">
                <div class="col-lg-4 col-md-6  portfolio-item" data-category="branding" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/1.png" alt="Brand Identity Design">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Branding</span>
                                    <h3 class=" portfolio-title">Brand Identity Design</h3>
                                    <p class=" portfolio-desc">Complete brand identity package with logo and guidelines</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6  portfolio-item" data-category="web" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/2.jpg" alt="Website UI Design">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Web Design</span>
                                    <h3 class=" portfolio-title">Modern Website UI</h3>
                                    <p class=" portfolio-desc">Responsive web interface with intuitive user experience</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6  portfolio-item" data-category="print" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/3.jpg" alt="Print Collateral">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Print Design</span>
                                    <h3 class=" portfolio-title">Premium Print Collateral</h3>
                                    <p class=" portfolio-desc">Business cards, brochures, and marketing materials</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6  portfolio-item" data-category="social" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/4.jpg" alt="Social Media Graphics">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Social Media</span>
                                    <h3 class=" portfolio-title">Social Media Campaign</h3>
                                    <p class=" portfolio-desc">Engaging posts and stories for brand engagement</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6  portfolio-item" data-category="branding" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/5.jpg" alt="Logo Design">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Branding</span>
                                    <h3 class=" portfolio-title">Creative Logo Design</h3>
                                    <p class=" portfolio-desc">Unique and memorable brand logos that stand out</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6  portfolio-item" data-category="web" style="transition: 0.3s;">
                    <div class=" portfolio-card">
                        <div class=" portfolio-image">
                            <img src="https://www.ezrankings.com/assets/images/creative-social-media/6.png" alt="App Interface">
                            <!-- <div class=" portfolio-overlay">
                                <div class=" overlay-content">
                                    <span class=" category-badge">Web Design</span>
                                    <h3 class=" portfolio-title">Mobile App Interface</h3>
                                    <p class=" portfolio-desc">Clean and modern mobile application design</p>

                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
<section class="process-section">
        <div class="container">
            <div class="section-title">
                <h2>Our Process</h2>
            </div>
            <p class="section-subtitle">
                At Clicknix - best graphic design company in India, we follow a simple and clear design process!
            </p>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-number">01</div>
                        <div class="connector-line d-none d-lg-block"></div>
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336h24V272H216c-13.3 0-24-10.7-24-24s10.7-24 24-24h48c13.3 0 24 10.7 24 24v88h8c13.3 0 24 10.7 24 24s-10.7 24-24 24H216c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"></path>
                            </svg>
                        </div>
                        <h3 class="process-title">Requirement Understanding</h3>
                        <p class="process-description">
                            We understand your business goals, design needs, target audience, and usage requirements.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-number">02</div>
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                <path d="M192 0c-41.8 0-77.4 26.7-90.5 64H64C28.7 64 0 92.7 0 128V448c0 35.3 28.7 64 64 64H320c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64H282.5C269.4 26.7 233.8 0 192 0zm0 64a32 32 0 1 1 0 64 32 32 0 1 1 0-64zM72 272a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm104-16H304c8.8 0 16 7.2 16 16s-7.2 16-16 16H176c-8.8 0-16-7.2-16-16s7.2-16 16-16zM72 368a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm88 0c0-8.8 7.2-16 16-16H304c8.8 0 16 7.2 16 16s-7.2 16-16 16H176c-8.8 0-16-7.2-16-16z"></path>
                            </svg>
                        </div>
                        <h3 class="process-title">Creative Planning</h3>
                        <p class="process-description">
                            We define the design style, layout, and visual direction aligned with your brand guidelines.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-number">03</div>
                        <div class="connector-line d-none d-lg-block"></div>
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path>
                            </svg>
                        </div>
                        <h3 class="process-title">Design Execution</h3>
                        <p class="process-description">
                            Our designers create high-quality visuals focused on clarity, consistency, and impact.
                        </p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="process-card">
                        <div class="process-number">04</div>
                        <div class="icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"></path>
                            </svg>
                        </div>
                        <h3 class="process-title">Review &amp; Final Delivery</h3>
                        <p class="process-description">
                            We refine designs based on your feedback and deliver final files in required formats.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
<script id="cookieyes" type="text/javascript" src="https://cdn-cookieyes.com/client_data/93952583ff5242c8783f135c/script.js"></script><iframe height="0" width="0" style="display: none; visibility: hidden;"></iframe>

<div><div class="grecaptcha-badge" data-style="bottomright" style="width: 256px; height: 60px; display: block; transition: right 0.3s; position: fixed; bottom: 14px; right: -186px; box-shadow: gray 0px 0px 5px; border-radius: 2px; overflow: hidden;"><div class="grecaptcha-logo"><iframe title="reCAPTCHA" width="256" height="60" role="presentation" name="a-6ohcxcwu7u7o" frameborder="0" scrolling="no" sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-top-navigation allow-modals allow-popups-to-escape-sandbox allow-storage-access-by-user-activation" src="https://www.google.com/recaptcha/api2/anchor?ar=1&amp;k=6Ldg4Z0pAAAAAHK_rZIIntHRdQk26Qy8V7ZRV1Py&amp;co=aHR0cHM6Ly93d3cuZXpyYW5raW5ncy5jb206NDQz&amp;hl=en&amp;v=N67nZn4AqZkNcbeMu4prBgzg&amp;size=invisible&amp;anchor-ms=20000&amp;execute-ms=30000&amp;cb=762fmd8kjfds"></iframe></div><div class="grecaptcha-error"></div><textarea id="g-recaptcha-response-100000" name="g-recaptcha-response" class="g-recaptcha-response" style="width: 250px; height: 40px; border: 1px solid rgb(193, 193, 193); margin: 10px 25px; padding: 0px; resize: none; display: none;"></textarea></div><iframe style="display: none;"></iframe></div><iframe id="chat-application-iframe" title="Smartsupp" aria-hidden="true" style="display: block; position: fixed; top: 0px; left: 0px; width: 1px; height: 1px; opacity: 0; border: none; z-index: -1; pointer-events: none;"></iframe><div id="smartsupp-widget-container"><!----><!----><!----> <!----><!----> <!----><div data-testid="widgetButtonFrame" style="border-radius: 9999px; box-shadow: rgba(0, 0, 0, 0.06) 0px 1px 6px, rgba(0, 0, 0, 0.12) 0px 2px 32px; color-scheme: normal; height: 56px; position: fixed; bottom: 24px; left: initial; right: 12px; z-index: 10000000; width: 109px;"><iframe allowfullscreen="" scrolling="no" id="widgetButtonFrame" title="Smartsupp widget button" style="position: absolute; width: 100%; height: 100%; border: none; display: block; text-align: left; margin: 0px; padding: 0px; top: 0px; left: 0px; opacity: 1;"></iframe><!----></div><!----> <!----><!----> <!----><!----><!----></div></body>

@endsection