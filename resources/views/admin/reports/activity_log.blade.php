@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Activity Log</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body p-0">
              <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($getRecord as $value)
                  <tr>
                    <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d M Y h:i A') }}</td>
                    <td>{{ $value->user->name ?? 'System' }}</td>
                    <td><span class="badge bg-info text-dark">{{ $value->action }}</span></td>
                    <td>{{ $value->description }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="4" class="text-center">No Activity Found.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              </div>
              <div style="padding: 10px; float: right;">
                  {!! $getRecord->links() !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
