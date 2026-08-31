@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">SMTP Settings</h3>
        </div>
        <div class="col-sm-6 text-end">
          Home / SMTP Settings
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
              <h3 class="card-title fw-bold">Update SMTP Settings</h3>
            </div>
            <form action="{{ route('admin.smtp.update') }}" method="post">
              @csrf
              <div class="card-body px-4 py-3">
                
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">App Name</label>
                    <input type="text" name="app_name" class="form-control" value="{{ !empty($getRecord) ? $getRecord->app_name : '' }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Mailer</label>
                    <input type="text" name="mail_mailer" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_mailer : 'smtp' }}">
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Host</label>
                    <input type="text" name="mail_host" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_host : '' }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Port</label>
                    <input type="text" name="mail_port" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_port : '' }}">
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Username</label>
                    <input type="text" name="mail_username" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_username : '' }}">
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Password</label>
                    <input type="text" name="mail_password" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_password : '' }}">
                  </div>
                </div>

                <div class="row">
                  <div class="col-md-4 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail Encryption</label>
                    <input type="text" name="mail_encryption" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_encryption : 'tls' }}">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail From Address</label>
                    <input type="text" name="mail_from_address" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_from_address : '' }}">
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="form-label text-secondary fw-semibold">Mail From Name</label>
                    <input type="text" name="mail_from_name" class="form-control" value="{{ !empty($getRecord) ? $getRecord->mail_from_name : '' }}">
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
