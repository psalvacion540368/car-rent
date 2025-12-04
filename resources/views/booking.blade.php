@extends('layouts.app')

@section('title', 'My Booking')

@section('content')
<!-- Page Header -->
<section class="page-header profile_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>My Booking</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="{{ url('/') }}">Home</a></li>
        <li>My Booking</li>
      </ul>
    </div>
  </div>
  <!-- Dark Overlay-->
  <div class="dark-overlay"></div>
</section>
<!-- /Page Header-->

<section class="user_profile inner_pages">
  <div class="container">
    <div class="user_profile_info gray-bg padding_4x4_40">
      <div class="upload_user_logo">
        <img src="{{ asset('assets/images/dealer-logo.jpg') }}" alt="image">
      </div>
      <div class="dealer_info">
        <h5>{{ $user->FullName }}</h5>
        <p>{{ $user->Address }}<br>
          {{ $user->City }}&nbsp;{{ $user->Country }}</p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-3 col-sm-3">
        @include('includes.sidebar') <!-- Assuming you have a sidebar partial -->
      </div>
      <div class="col-md-6 col-sm-8">
        <div class="profile_wrap">
          <h5 class="uppercase underline">My Bookings</h5>
          <div class="my_vehicles_list">
            <ul class="vehicle_listing">
              @if($bookings->count() > 0)
                @foreach($bookings as $booking)
                  <li>
                    <div class="vehicle_img">
                      <a href="{{ route('vehicle.details', ['vhid' => $booking->vehicle->id]) }}">
                        <img src="{{ asset('admin/img/vehicleimages/' . $booking->vehicle->Vimage1) }}" alt="image">
                      </a>
                    </div>
                    <div class="vehicle_title">
                      <h6>
                        <a href="{{ route('vehicle.details', ['vhid' => $booking->vehicle->id]) }}">
                          {{ $booking->vehicle->brand->BrandName ?? 'N/A' }}, {{ $booking->vehicle->VehiclesTitle }}
                        </a>
                      </h6>
                      <p><b>From Date:</b> {{ $booking->FromDate }}<br /> <b>To Date:</b> {{ $booking->ToDate }}</p>
                    </div>
                    @if($booking->Status == 1)
                      <div class="vehicle_status">
                        <a href="#" class="btn outline btn-xs active-btn">Confirmed</a>
                        <div class="clearfix"></div>
                      </div>
                    @elseif($booking->Status == 2)
                      <div class="vehicle_status">
                        <a href="#" class="btn outline btn-xs">Cancelled</a>
                        <div class="clearfix"></div>
                      </div>
                    @else
                      <div class="vehicle_status">
                        <a href="#" class="btn outline btn-xs">Not Confirm yet</a>
                        <div class="clearfix"></div>
                      </div>
                    @endif
                    <div style="float: left">
                      <p><b>Message:</b> {{ $booking->message }}</p>
                    </div>
                  </li>
                @endforeach
              @else
                <p>No bookings found.</p>
              @endif
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /my-vehicles-->
@endsection