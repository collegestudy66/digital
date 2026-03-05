
@extends('frontnd.layout.app')

@section('content')
<link rel="stylesheet" href=" {{ asset('assets/css/contact-us.css') }}">
<main class="inner-page-title ">
   <div class="breadcrumb-top">
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="left">
               <ul itemscope="" itemtype="https://schema.org/BreadcrumbList">
                  <li style="display:inline" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                     <a href="{{ route('home.index') }}" itemprop="item"><span itemprop="name">Home</span></a>
                     <meta itemprop="position" content="1">
                  </li>
                  <li style="display:inline" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
                     <i class="fa fa-angle-right" aria-hidden="true"></i>
                     <a href="https://www.ezrankings.com/contact-us.html" itemprop="item"><span itemprop="name">Contact Us</span></a>
                     <meta itemprop="position" content="2">
                  </li>
               </ul>
            </div>
            <h1 style="margin:0;">Contact Us</h1>
         </div>
      </div>
   </div>
</div></main>
<!-- Contact Us Start Here -->
<section class="contact-us-page show">
   <div class="container">
      <div class="row">
         <div class="col-md-6 text-center">
             <div class="wrap-title pb30">
               <h2>Experience Real Growth</h2>
               <p>Partner with Clicknix and experience growth that</p>
            </div>
            <div id="msgSubmit" class="text-center"></div>
            <div class="row">
               <form method="post" action="{{route('about.store')}}" id="contact_form" class="row form-colom">
                  @csrf
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="name" class="form-control effect-8" placeholder="Name" required="" maxlength="75">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="email" name="email" class="form-control effect-8" placeholder="Email" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="tel" name="phone" class="form-control effect-8" placeholder="Phone" required="" pattern=".{9,14}">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                    <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="company" class="form-control effect-8" placeholder="Company" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="website" class="form-control effect-8" placeholder="Website URL" maxlength="200">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <select name="service" class="form-control effect-8" required="">
                           <option value=""> --Select Services--</option>
                           <option value="SEO"> SEO</option>
                           <option value="SMO"> SMO</option>
                           <option value="PPC"> PPC</option>
                           <option value="Website Designing"> Website Designing</option>
                           <option value="Web Development"> Web Development</option>
                           <option value="Mobile Application Development"> Mobile Application Development</option>
                           <option value="Website Redesign"> Website Redesign</option>
                           <option value="Other">Other</option>

                        </select>
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-12 mr0">
                     <div class="form-group">
                        <textarea name="description" class="form-control effect-8" required="" placeholder="Please provide a description of your need or project" maxlength="255"></textarea>
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                   <div class="col-md-12 mr0">
                     <div class="form-group">
                        <input type="text" name="hear_about_us" class="form-control effect-8" placeholder="How did you hear about us?" maxlength="200">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class=" col-md-12 text-center ">
                     <input type="hidden" name="form_title" value="Contact Us">
                     <!-- <input type="hidden" name="current_page_url" value="https://www.ezrankings.com/contact-us.html"> -->
                     <input type="submit" class="btn btn-success submitbtn" value="Submit">
                     <div class="submit__overlay1"></div>
                     <br><span class="msg"></span>
                  </div>
               </form>
               <div class="text-center col-md-12">
                    <p> Need immediate assistance? Call us now at <a href="tel:+91-956-013-3711">+91-956-013-3711</a> or drop an email at <a href="mailto:contactus@ezrankings.com">contactus@ezrankings.com</a></p>
               </div>
            </div>
         </div>
         <!--  replace one address here -->
           <div class="col-md-6 text-center">
             <div class="wrap-title pb30">
               <h2>Want To Enhance Your Market Presence?</h2>
               <p>Boost your market presence in just 3 simple steps:</p>
            </div>

          <ul class="contact-us-about">
            <li>
               <h3>Connect with Us</h3>
               <p>Fill out our simple contact form, and our team will connect with you to understand your business needs and objectives.</p>
            </li>
             <li>
               <h3>Proposed Plan of Action</h3>
               <p>Our specialists will work alongside you to create and execute personalized, data-driven plan of action designed to achieve your specific goals.</p>
            </li>
             <li>
               <h3>Achieve Lasting Growth</h3>
               <p>Strengthen your digital presence and expand your brand’s reach. Our approach ensures you see measurable results month-over-month, setting your business up for sustained success.</p>
            </li>
          </ul>

         </div>
      </div>
   </div>
</section>
<section class="address-section show">
   <div class="container">
      <div class="row">
         <div class="col-md-12 after-line col-sm-12">
            <div class="row">
               <div class="col-md-6 contact-colom">
                  <h2>CORPORATE OFFICE</h2>
                  <div class="address">
                     <i class="fa fa-map-marker" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i>
                     <div>C-13, Sewak Park,Dwarka More <br> Pin - 110059 New Delhi , India
                     </div>
                  </div>
                  <p> <i class="fa fa-envelope" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i> <a href="mailto:contactus@ezrankings.com" contenteditable="false" style="cursor: pointer;">contactus@ezrankings.com</a></p>
                  <p><i class="fa fa-phone" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i><a href="tel:+91-9560133711" onclick="ga('send', 'event', 'Phone Call Tracking', 'Click to Call', '+91-9560133711', 0);" contenteditable="false" style="cursor: pointer;"> +91-9560133711</a></p>
                  <p><i class="fa fa-phone" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i><a href="tel:0120-4580130" onclick="ga('send', 'event', 'Phone Call Tracking', 'Click to Call', '0120-4580130', 0);" contenteditable="false" style="cursor: pointer;"> 0120-4580130</a></p>
                  <p><i class="fa fa-globe" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i><a href="https://www.ezrankings.com" target="_blank" contenteditable="false" style="cursor: pointer;">www.ezrankings.com</a></p>
               </div>
               <!-- <div class="col-md-6 after-line">
                  <div class="contact-colom">
                     <h2>REGISTERED OFFICE</h2>
                     <div class="address"><i class="fa fa-map-marker" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i>
                        203-F, Pocket-1,
                        Mayur Vihar, Phase-1, <br>
                        Delhi 110091, India
                     </div>
                     <p> <i class="fa fa-envelope" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i> <a href="mailto:contactus@ezrankings.com" contenteditable="false" style="cursor: pointer;">contactus@ezrankings.com</a></p>
                     <p><i class="fa fa-phone" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i><a href="tel:+91-9560133711" onclick="ga('send', 'event', 'Phone Call Tracking', 'Click to Call', '+91-9560133711', 0);" contenteditable="false" style="cursor: pointer;"> +91-9560133711</a></p>
                     <p><i class="fa fa-globe" style="margin: 0px 14px 0px 0px" aria-hidden="true"></i><a href="https://www.ezrankings.com" target="_blank" contenteditable="false" style="cursor: pointer;">www.ezrankings.com</a></p>
                     <p>&nbsp;</p>
                  </div>
               </div> -->
            </div>
            <div class="map">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.6712389144386!2d77.28972531508202!3d28.609637982426918!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce4984028e103%3A0x6b67a8ba9eaf65a6!2sEZ+Rankings-+SEO+Company+India!5e0!3m2!1sen!2s!4v1507637061212" style="width:100%; height:324px; border:0;" allowfullscreen=""></iframe>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
