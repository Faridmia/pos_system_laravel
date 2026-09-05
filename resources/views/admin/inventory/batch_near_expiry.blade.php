@extends('admin.layouts.app')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>{{ $header_title }}</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
          <li class="breadcrumb-item active">{{ $header_title }}</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          @include('_message')
          <div class="card">
            <div class="card-header">
                <h5 class="card-title">{{ $header_title }} List</h5>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Batch Number</th>
                    <th>Mfg Date</th>
                    <th>Expiry Date</th>
                    <th>Remaining Stock</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($batches as $batch)
                  <tr class="table-warning">
                    <td>{{ $batch->product ? $batch->product->product_code : '' }}</td>
                    <td>{{ $batch->product ? $batch->product->name_product : '' }}</td>
                    <td>{{ $batch->batch_number }}</td>
                    <td>{{ $batch->mfg_date }}</td>
                    <td>{{ \Carbon\Carbon::parse($batch->expiry_date)->format('Y-m-d') }}</td>
                    <td>{{ $batch->stock }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center">No products near expiry found!</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

</main>
@endsection
