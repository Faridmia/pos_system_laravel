@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Print Product Barcodes</h3>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6 offset-md-3">
          @include('admin.layouts._message')
          <div class="card card-primary card-outline shadow-sm mb-4">
            <div class="card-body">
              <form action="{{ route('admin.barcode.print') }}" method="post" target="_blank">
                  @csrf
                  <div class="mb-3">
                      <label class="form-label">Select Product <span class="text-danger">*</span></label>
                      <select name="product_id" class="form-select" required>
                          <option value="">-- Select Product --</option>
                          @foreach($products as $product)
                              <option value="{{ $product->id }}">
                                {{ $product->name_product }} 
                                ({{ $product->sku ? 'SKU: '.$product->sku : 'Code: '.$product->product_code }})
                              </option>
                          @endforeach
                      </select>
                  </div>
                  <div class="mb-4">
                      <label class="form-label">Number of Labels <span class="text-danger">*</span></label>
                      <input type="number" name="quantity" class="form-control" value="10" min="1" max="100" required>
                  </div>
                  <div class="d-grid">
                      <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-printer"></i> Generate & Print</button>
                  </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
