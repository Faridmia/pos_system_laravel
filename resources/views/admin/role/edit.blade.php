@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Edit Role</h1>
                </div>
            </div>
        </div>
    </section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary card-outline mb-4">
                  @include('admin.layouts._message')
                  <form action="{{ route('admin.role.update', $role->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}
                    <div class="card-body">
                      <div class="mb-3">
                        <label class="form-label">Role Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                      </div>
                      <div class="mb-3">
                          <label class="form-label">Permissions</label>
                          <div class="row">
                              @foreach($permissions as $permission)
                                  <div class="col-md-4">
                                      <div class="form-check">
                                          <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                          <label class="form-check-label" for="perm_{{ $permission->id }}">
                                              {{ $permission->name }}
                                          </label>
                                      </div>
                                  </div>
                              @endforeach
                          </div>
                      </div>
                    </div>
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                </div>
              </div>
        </div>
    </div>
</div>

@endsection
