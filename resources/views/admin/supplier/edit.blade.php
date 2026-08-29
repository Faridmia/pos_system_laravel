@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Edit Supplier</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="{{ route('admin.supplier.update', $supplier->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>Supplier Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="supplier_name" value="{{ old('supplier_name', $supplier->supplier_name) }}" required placeholder="Enter Name">
                  <div style="color:red">{{ $errors->first('supplier_name') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Telephone</label>
                  <input type="text" class="form-control" name="supplier_telephone" value="{{ old('supplier_telephone', $supplier->supplier_telephone) }}" placeholder="Enter Telephone">
                  <div style="color:red">{{ $errors->first('supplier_telephone') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Address</label>
                  <textarea class="form-control" name="supplier_address" placeholder="Enter Address">{{ old('supplier_address', $supplier->supplier_address) }}</textarea>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.supplier.list') }}" class="btn btn-secondary">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
