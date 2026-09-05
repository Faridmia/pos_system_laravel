@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Website Settings</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / Website Settings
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
              <h3 class="card-title fw-bold">Update Website Settings</h3>
            </div>
            <form action="{{ route('admin.setting.update') }}" method="post" enctype="multipart/form-data">
              @csrf
              <div class="card-body px-4 py-3">
                
                <div class="row">
                  <div class="col-md-12 mb-4">
                    <label class="form-label text-secondary fw-semibold">Website Name</label>
                    <input type="text" name="website_name" class="form-control" value="{{ !empty($getRecord) ? $getRecord->website_name : '' }}">
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label text-secondary fw-semibold">Logo</label>
                    <input type="file" name="logo" class="form-control">
                    @if(!empty($getRecord) && !empty($getRecord->logo))
                        <div class="mt-2">
                            <img src="{{ $getRecord->getLogoUrl() }}" style="max-height: 50px;">
                        </div>
                    @endif
                  </div>
                  
                  <div class="col-md-6 mb-4">
                    <label class="form-label text-secondary fw-semibold">Favicon</label>
                    <input type="file" name="favicon" class="form-control">
                    @if(!empty($getRecord) && !empty($getRecord->favicon))
                        <div class="mt-2">
                            <img src="{{ $getRecord->getFaviconUrl() }}" style="max-height: 50px;">
                        </div>
                    @endif
                  </div>
                </div>
                
                <hr class="my-4">
                <h5 class="fw-bold mb-3 text-primary">Loyalty & Rewards Configuration</h5>
                
                <div class="row">
                  <div class="col-md-4 mb-4">
                    <label class="form-label text-secondary fw-semibold">Value per Point ($)</label>
                    <input type="number" step="0.0001" name="point_value" class="form-control" value="{{ !empty($getRecord) ? $getRecord->point_value : 0.10 }}" required>
                    <small class="text-muted">How much discount does 1 point give?</small>
                  </div>
                  
                  <div class="col-md-4 mb-4">
                    <label class="form-label text-secondary fw-semibold">Points Earned per Dollar ($)</label>
                    <input type="number" step="0.0001" name="points_per_dollar" class="form-control" value="{{ !empty($getRecord) ? $getRecord->points_per_dollar : 0.10 }}" required>
                    <small class="text-muted">E.g. 0.10 means $10 spent = 1 point earned.</small>
                  </div>
                  
                  <div class="col-md-4 mb-4">
                    <label class="form-label text-secondary fw-semibold">Point Expiry (Days)</label>
                    <input type="number" name="point_expiry_days" class="form-control" value="{{ !empty($getRecord) ? $getRecord->point_expiry_days : 365 }}" required>
                    <small class="text-muted">How many days until earned points expire?</small>
                  </div>
                </div>
                </div>

              </div>
              <div class="card-footer bg-transparent border-top-0 pb-4 px-4 text-end">
                <button type="submit" class="btn btn-primary btn-lg px-4 fw-semibold">Update Settings</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
