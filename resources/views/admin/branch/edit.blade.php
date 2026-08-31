@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Edit Branch</h1>
                </div>
            </div>
        </div>
    </section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline mb-4">
                  @include('admin.layouts._message')
                  <form action="{{ route('admin.branches.update', $getRecord->id) }}" method="POST">
                    {{ csrf_field() }}
                    <div class="card-body">
                      <div class="mb-3">
                        <label class="form-label">Branch Name <span style="color:red">*</span></label>
                        <input type="text" name="name" value="{{ $getRecord->name }}" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" value="{{ $getRecord->address }}" class="form-control">
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" value="{{ $getRecord->phone }}" class="form-control">
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $getRecord->email }}" class="form-control">
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                          <option {{ ($getRecord->status == 1) ? 'selected' : '' }} value="1">Active</option>
                          <option {{ ($getRecord->status == 0) ? 'selected' : '' }} value="0">Inactive</option>
                        </select>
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

@endsection
