@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12">
          <h3 class="mb-0">Edit Coupon</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="" method="post">
              @csrf
              <div class="card-body">
                  <div class="row">
                      <div class="form-group col-md-6 mb-3">
                        <label>Coupon Code <span style="color:red">*</span></label>
                        <input type="text" class="form-control" name="code" value="{{ old('code', $getRecord->code) }}" required>
                        <div style="color:red">{{ $errors->first('code') }}</div>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>Type <span style="color:red">*</span></label>
                        <select class="form-control" name="type" required>
                            <option {{ ($getRecord->type == 'percentage') ? 'selected' : '' }} value="percentage">Percentage (%)</option>
                            <option {{ ($getRecord->type == 'fixed') ? 'selected' : '' }} value="fixed">Fixed Amount ($)</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>Discount Value <span style="color:red">*</span></label>
                        <input type="number" step="0.01" class="form-control" name="discount_value" value="{{ old('discount_value', $getRecord->discount_value) }}" required>
                      </div>
                      
                      <div class="form-group col-md-6 mb-3">
                        <label>Usage Limit (Total) <span style="color:red">*</span></label>
                        <input type="number" class="form-control" name="usage_limit" value="{{ old('usage_limit', $getRecord->usage_limit) }}" required>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>Start Date <span style="color:red">*</span></label>
                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $getRecord->start_date) }}" required>
                      </div>

                      <div class="form-group col-md-6 mb-3">
                        <label>End Date <span style="color:red">*</span></label>
                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $getRecord->end_date) }}" required>
                      </div>

                      <div class="form-group col-md-12 mb-3">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option {{ ($getRecord->status == 1) ? 'selected' : '' }} value="1">Active</option>
                            <option {{ ($getRecord->status == 0) ? 'selected' : '' }} value="0">Inactive</option>
                        </select>
                      </div>
                  </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
