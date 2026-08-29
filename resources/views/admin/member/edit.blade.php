@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Edit Member</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="{{ route('admin.member.update', $member->id) }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>Code Member <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="code_member" value="{{ old('code_member', $member->code_member) }}" required placeholder="Enter Code">
                  <div style="color:red">{{ $errors->first('code_member') }}</div>
                </div>
                
                <div class="form-group mb-3">
                  <label>Name Member <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="name_member" value="{{ old('name_member', $member->name_member) }}" required placeholder="Enter Name">
                  <div style="color:red">{{ $errors->first('name_member') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Telephone</label>
                  <input type="text" class="form-control" name="telefone" value="{{ old('telefone', $member->telefone) }}" placeholder="Enter Telephone">
                  <div style="color:red">{{ $errors->first('telefone') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Address</label>
                  <textarea class="form-control" name="address" placeholder="Enter Address">{{ old('address', $member->address) }}</textarea>
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.member.list') }}" class="btn btn-secondary">Cancel</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
