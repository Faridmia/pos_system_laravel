@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Module Settings</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / Settings / Module Settings
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          @include('admin.layouts._message')
          
          <div class="card card-primary card-outline mb-4 shadow-sm">
            <div class="card-header bg-transparent border-bottom-0 pt-4 px-4">
              <h3 class="card-title fw-bold">Business Modules Configuration</h3>
            </div>
            <form action="{{ route('admin.setting.modules.update') }}" method="post">
              @csrf
              <div class="card-body px-4 py-3">
                <p class="text-muted small mb-4">Toggle the modules below to enable or disable specific features for your business type.</p>
                
                <div class="row">
                  @php
                    $modules = [
                      'module_retail' => 'Retail (Standard POS)',
                      'module_pharmacy' => 'Pharmacy (Batch & Expiry)',
                      'module_restaurant' => 'Restaurant (Tables & KOT)',
                      'module_grocery' => 'Grocery / Supermarket',
                      'module_fashion' => 'Fashion & Boutique (Sizes/Colors)',
                      'module_electronics' => 'Electronics (IMEI/Serial)',
                      'module_hardware' => 'Hardware & Materials',
                      'module_wholesale' => 'Wholesale (B2B)',
                      'module_distributor' => 'Distributor / Delivery',
                      'module_warehouse' => 'Warehouse & Inventory',
                      'module_service' => 'Service & Booking',
                      'module_repair' => 'Repair Shop (Ticketing)'
                    ];
                  @endphp
                  
                  @foreach($modules as $key => $label)
                  <div class="col-md-3 col-sm-4 col-6 mb-3">
                    <div class="form-check form-switch">
                      <input class="form-check-input" type="checkbox" role="switch" id="{{ $key }}" name="{{ $key }}" value="1" {{ (!empty($getRecord) && $getRecord->$key) ? 'checked' : '' }}>
                      <label class="form-check-label" for="{{ $key }}">{{ $label }}</label>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
              <div class="card-footer bg-transparent border-top-0 pb-4 px-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg px-4 fw-semibold">Save Module Settings</button>
              </div>
            </form>
          </div>
          
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
