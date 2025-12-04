<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="">
<meta name="description" content="">
<title>Car Rental Portal</title>
<!--Bootstrap -->
<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}" type="text/css">
<link rel="stylesheet" href="{{ asset('assets/css/owl.transitions.css') }}" type="text/css">
<link href="{{ asset('assets/css/slick.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/bootstrap-slider.min.css') }}" rel="stylesheet">
<link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">
<link rel="stylesheet" id="switcher-css" type="text/css" href="{{ asset('assets/switcher/css/switcher.css') }}" media="all" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/red.css') }}" title="red" media="all" data-default-color="true" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/orange.css') }}" title="orange" media="all" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/blue.css') }}" title="blue" media="all" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/pink.css') }}" title="pink" media="all" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/green.css') }}" title="green" media="all" />
<link rel="alternate stylesheet" type="text/css" href="{{ asset('assets/switcher/css/purple.css') }}" title="purple" media="all" />
<link rel="apple-touch-icon-precomposed" sizes="144x144" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-144-precomposed.png') }}">
<link rel="apple-touch-icon-precomposed" sizes="114x114" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-114-precomposed.html') }}">
<link rel="apple-touch-icon-precomposed" sizes="72x72" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-72-precomposed.png') }}">
<link rel="apple-touch-icon-precomposed" href="{{ asset('assets/images/favicon-icon/apple-touch-icon-57-precomposed.png') }}">
<link rel="shortcut icon" href="{{ asset('assets/images/favicon-icon/favicon.png') }}">
<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,900" rel="stylesheet"> 
</head>
<body>

<!-- Start Switcher -->
@include('includes.colorswitcher')
<!-- /Switcher -->         

<!--Header-->
@include('includes.header')
<!-- /Header --> 

<!-- Banners -->
<section id="banner" class="banner-section">
  <div class="container">
    <div class="div_zindex">
      <div class="row">
        <div class="col-md-5 col-md-push-7">
          <div class="banner_content">
            <h1>Find the ideal car for you.</h1>
            <p>We have more cars for you to choose. </p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /Banners --> 

<!-- Resent Cat-->
<section class="section-padding gray-bg">
  <div class="container">
    <div class="section-header text-center">
      <h2>Find the Best <span>Car For You</span></h2>
      <p>It is above all the uncompromising, performance-oriented aesthetic that unmistakeably reveals its ambitions. Not elegant but extravagant. Not conventional but individual.</p>
    </div>
    <div class="row"> 
      
      <!-- Nav tabs -->
      <div class="recent-tab">
        <ul class="nav nav-tabs" role="tablist">
          <li role="presentation" class="active"><a href="#resentnewcar" role="tab" data-toggle="tab">New Car</a></li>
        </ul>
      </div>
      <!-- Recently Listed New Cars -->
      <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="resentnewcar">
          @if(isset($vehicles) && $vehicles->count() > 0)
            @foreach($vehicles as $vehicle)
              <div class="col-list-3">
                <div class="recent-car-list">
                  <div class="car-info-box"> 
                    <a href="{{ route('vehicle.details', ['vhid' => $vehicle->id]) }}">
                      <img src="{{ asset('admin/img/vehicleimages/' . $vehicle->Vimage1) }}" class="img-responsive" alt="image">
                    </a>
                    <ul>
                      <li><i class="fa fa-car" aria-hidden="true"></i>{{ $vehicle->FuelType }}</li>
                      <li><i class="fa fa-calendar" aria-hidden="true"></i>{{ $vehicle->ModelYear }} Model</li>
                      <li><i class="fa fa-user" aria-hidden="true"></i>{{ $vehicle->SeatingCapacity }} seats</li>
                    </ul>
                  </div>
                  <div class="car-title-m">
                    <h6><a href="{{ route('vehicle.details', ['vhid' => $vehicle->id]) }}">{{ $vehicle->BrandName }}, {{ $vehicle->VehiclesTitle }}</a></h6>
                    <span class="price">${{ $vehicle->PricePerDay }} /Day</span> 
                  </div>
                  <div class="inventory_info_m">
                    <p>{{ Str::limit($vehicle->VehiclesOverview, 70) }}</p>
                  </div>
                </div>
              </div>
            @endforeach
          @else
            <p>No vehicles available at the moment.</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /Resent Cat --> 

<!-- Fun Facts-->
<section class="fun-facts-section">
  <div class="container div_zindex">
    <div class="row">
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-calendar" aria-hidden="true"></i>40+</h2>
            <p>Years In Business</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-car" aria-hidden="true"></i>1200+</h2>
            <p>New Cars For Sale</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-car" aria-hidden="true"></i>1000+</h2>
            <p>Used Cars For Sale</p>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-xs-6 col-sm-3">
        <div class="fun-facts-m">
          <div class="cell">
            <h2><i class="fa fa-user-circle-o" aria-hidden="true"></i>600+</h2>
            <p>Satisfied Customers</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Fun Facts--> 

<!--Testimonial -->
<section class="section-padding testimonial-section parallex-bg">
  <div class="container div_zindex">
    <div class="section-header white-text text-center">
      <h2>Our Satisfied <span>Customers</span></h2>
    </div>
    <div class="row">
      <div id="testimonial-slider">
        @if(isset($testimonials) && $testimonials->count() > 0)
          @foreach($testimonials as $testimonial)
            <div class="testimonial-m">
              <div class="testimonial-img"> <img src="{{ asset('assets/images/cat-profile.png') }}" alt="" /> </div>
              <div class="testimonial-content">
                <div class="testimonial-heading">
                  <h5>{{ $testimonial->FullName }}</h5>
                  <p>{{ $testimonial->Testimonial }}</p>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <p>No testimonials available at the moment.</p>
        @endif
      </div>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Testimonial--> 

<!--Footer -->
@include('includes.footer')
<!-- /Footer--> 

<!--Back to top-->
<div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<!--/Back to top--> 

<!--Login-Form -->
@include('includes.login')
<!--/Login-Form --> 

<!--Register-Form -->
@include('includes.registration')
<!--/Register-Form --> 

<!--Forgot-password-Form -->
@include('includes.forgotpassword')
<!--/Forgot-password-Form --> 

<!-- Scripts --> 
<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.min.js') }}"></script> 
<script src="{{ asset('assets/js/interface.js') }}"></script> 
<!--Switcher-->
<script src="{{ asset('assets/switcher/js/switcher.js') }}"></script>
<!--bootstrap-slider-JS--> 
<script src="{{ asset('assets/js/bootstrap-slider.min.js') }}"></script> 
<!--Slider-JS--> 
<script src="{{ asset('assets/js/slick.min.js') }}"></script> 
<script src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>

</body>
</html>