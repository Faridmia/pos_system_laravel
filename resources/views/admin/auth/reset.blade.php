<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" />
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}">
  </head>
  <body class="login-page bg-body-secondary">
    <div class="login-box">
      <div class="login-logo mb-4 text-center">
        <a href="#" class="text-decoration-none">
          <b class="fs-1 text-primary">POS</b> <span class="fs-3 text-secondary">System</span>
        </a>
      </div>
      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body login-card-body p-4 rounded-4">
          <h4 class="login-box-msg text-center fw-semibold mb-3">Reset Password</h4>
          <p class="text-center text-muted mb-4">Enter your new password below.</p>
          
          @include('admin.layouts._message')
          
          <form action="{{ route('admin.reset.update') }}" method="post">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="input-group mb-3">
              <input type="password" name="password" class="form-control" placeholder="New Password" required />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>

            <div class="input-group mb-3">
              <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            
            <div class="row mt-4">
              <div class="col-12">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </body>
</html>
