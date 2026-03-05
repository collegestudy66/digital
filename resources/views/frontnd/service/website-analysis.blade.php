
@extends('frontnd.layout.app')

@section('content')
<link rel="stylesheet" href=" {{ asset('assets/css/free-website-analysis.css') }}">
<link rel="stylesheet" href=" {{ asset('assets/css/free-website-analysis-mobile.css') }}">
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
                     <a href="https://www.ezrankings.com/free-website-analysis.html" itemprop="item"><span itemprop="name">Free Website Analysis</span></a>
                     <meta itemprop="position" content="2">
                  </li>
               </ul>
            </div>
            <h1 style="margin:0;">Free Website Analysis</h1>
         </div>
      </div>
   </div>
</main>

<!-- Contact Us Start Here -->

<section class="free-website-analysis" >
   <div class="container">
      <div class="row">
         <div class="col-md-12 text-center">
            <div class="section-title-wrap pb30">
               <h2>Free Website Analysis</h2>
               <p>Your free instant website analysis is key to attracting <br>
                  new customers &amp; beating your competitors
               </p>
            </div>
         </div>
         <div class="col-md-12 text-center">
            <div class="row">
               <form method="post" class="row form-colom" action="{{route('enquiry.website_analysis')}}">
                  @csrf
                  <div class="col-md-12">
                   <div class="goal-wrap">
                     <h2>Select Your Goal</h2>
                     <div class="radio-group">
                       <label class="radio-label">
                         <input type="radio" name="goal" value="keyword-rankings">
                         <span>Improve My Keyword Rankings</span>
                       </label>
                       <label class="radio-label">
                         <input type="radio" name="goal" value="website-traffic">
                         <span>Increase My Website Traffic</span>
                       </label>
                       <label class="radio-label">
                         <input type="radio" name="goal" value="leads-sales">
                         <span>Generate Leads/Sales</span>
                       </label>
                       <label class="radio-label">
                         <input type="radio" name="goal" value="overall-growth">
                         <span>I Want Overall Growth</span>
                       </label>
                     </div>
                   </div>
                 </div>

                  <div class="col-md-4 mr0">
                     <div class="form-group">
                        <input type="text" name="name" class="form-control effect-8" placeholder="Name" required="">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-4 mr0">
                     <div class="form-group">
                        <input type="email" name="email" class="form-control effect-8" placeholder="Email" required="">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-4 mr0">
                     <div class="form-group">
                        <input type="tel" name="phone" class="form-control effect-8" placeholder="Phone" required="" pattern=".{9,14}">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="company" class="form-control effect-8" placeholder="Company/Organization" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="website" class="form-control effect-8" placeholder="Website URL" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                   <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="target" class="form-control effect-8" placeholder="Target Market*" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-6 mr0">
                     <div class="form-group">
                        <input type="text" name="service" class="form-control effect-8" placeholder="Services Interested*" required="" maxlength="100">
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class="col-md-12 mr0">
                     <div class="form-group">
                       <textarea name="message" class="form-control effect-8" placeholder="Share your requirement"></textarea>
                        <span class="focus-border"><i></i></span>
                     </div>
                  </div>
                  <div class=" col-md-12 text-center">
                     <input type="hidden" name="form_title" value="Free Website Analysis">
                     <input type="submit" class="btn btn-success" value="SEND ME FREE PROPOSAL">
                     {{-- <input type="hidden" name="action" value="submit"> --}}
                     <p class="message"></p>
                  </div>
               </form>
               <p> Need immediate assistance? Call us now at <a href="tel:+91-956-013-3711">+91-956-013-3711</a> or drop an email at <a href="mailto:contactus@ezrankings.com">contactus@ezrankings.com</a></p>
            </div>
         </div>
      </div>
   </div>
</section>
<script>
    // JavaScript to handle radio button clicks and background color changes
    document.querySelectorAll('.goal-wrap input[type="radio"]').forEach(radio => {
      radio.addEventListener('change', function() {
        // Reset all labels to default background
        document.querySelectorAll('.goal-wrap .radio-label').forEach(label => {
          label.style.backgroundColor = '#ffffff';
        });
        // Set selected label background to light yellow
        if (this.checked) {
          this.parentElement.style.backgroundColor = '#f9cf2f';
        }
      });
    });
  </script>
  @endsection

