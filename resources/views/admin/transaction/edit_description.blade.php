@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Transaction Description</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / Update Transaction Description
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card card-warning">
            <div class="card-header border-top border-warning border-3">
              <h3 class="card-title">Update Transaction Description</h3>
            </div>
            <form action="{{ route('admin.transaction.update', $getRecord->id) }}" method="post">
              @csrf
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3">
                    <label>Description</label>
                  </div>
                  <div class="col-md-9">
                    <div class="form-group mb-3">
                      <textarea class="form-control" name="description" rows="10" placeholder="Enter Description">{{ old('description', $getRecord->description) }}</textarea>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="card-footer d-flex justify-content-between bg-white border-top">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('admin.transaction.list') }}" class="btn btn-primary">Back</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
