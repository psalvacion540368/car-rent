@extends('layouts.app')

@section('title', $vehicle->VehiclesTitle . ' - Details')

@section('content')
<!-- Page Header -->
<section class="page-header listing_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>{{ $vehicle->VehiclesTitle }}</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>{{ $vehicle->VehiclesTitle }}</li>
      </ul>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Page Header-->

<section class="listing-detail">
  <div class="container">
    <div class="listing_detail_head row">
      <div class="col-md-9">
        <h2>{{ $vehicle->brand->BrandName ?? 'N/A' }}, {{ $vehicle->VehiclesTitle }}</h2>
      </div>
      <div class="col-md-3">
        <div class="price_info">
          <p>${{ $vehicle->PricePerDay }} <span class="lnr lnr-tag"></span></p>
          <p>Per Day</p>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-md-9">
        <div class="listing_images">
          <div class="listing_images_slider">
            <div><img src="{{ asset('admin/img/vehicleimages/' . $vehicle->Vimage1) }}" alt="image"></div>
            @if($vehicle->Vimage2)
              <div><img src="{{ asset('admin/img/vehicleimages/' . $vehicle->Vimage2) }}" alt="image"></div>
            @endif
            <!-- Add more images if available -->
          </div>
        </div>
        <div class="listing_more_info">
          <div class="listing_detail_wrap">
            <div class="listing_specs">
              <h3>Specifications</h3>
              <ul>
                <li><i class="fa fa-car"></i>{{ $vehicle->FuelType }}</li>
                <li><i class="fa fa-calendar"></i>{{ $vehicle->ModelYear }} Model</li>
                <li><i class="fa fa-user"></i>{{ $vehicle->SeatingCapacity }} Seats</li>
                <!-- Add more specs as needed -->
              </ul>
            </div>
            <div class="listing_overview">
              <h3>Overview</h3>
              <p>{{ $vehicle->VehiclesOverview }}</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <aside class="sidebar">
          @if($user)
            <div class="widget_shadow">
              <h4>Book this Car</h4>
              <form method="POST" action="{{ route('vehicle.book', $vehicle->id) }}">
                @csrf
                <div class="form-group">
                  <label>From Date</label>
                  <input type="date" class="form-control" name="fromdate" required>
                </div>
                <div class="form-group">
                  <label>To Date</label>
                  <input type="date" class="form-control" name="todate" required>
                </div>
                <div class="form-group">
                  <label>Message</label>
                  <textarea class="form-control" name="message" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-block">Book Now</button>
              </form>
            </div>
          @else
            <p>Please <a href="{{ route('login') }}">log in</a> to book this vehicle.</p>
          @endif
        </aside>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
  // Add any JS for image slider (e.g., Slick)
  $('.listing_images_slider').slick();
</script>
@endsection