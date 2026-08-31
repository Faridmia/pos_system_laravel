@extends('admin.layouts.app')

@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-12 text-center">
          <h1 class="display-1 text-danger mt-5">404</h1>
          <h2>Page Not Found</h2>
          <p class="lead">The page you are looking for does not exist or has been moved.</p>
          <a href="{{ url('admin/dashboard') }}" class="btn btn-primary mt-3">Back to Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
