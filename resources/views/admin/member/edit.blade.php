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
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email', $member->email) }}" placeholder="Enter Email">
                  <div style="color:red">{{ $errors->first('email') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Customer Group</label>
                  <select class="form-control" name="customer_group_id">
                    <option value="">Select Group</option>
                    @foreach($customer_groups as $group)
                      <option value="{{ $group->id }}" {{ old('customer_group_id', $member->customer_group_id) == $group->id ? 'selected' : '' }}>{{ $group->name }} ({{ $group->discount_percent }}% Discount)</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group mb-3">
                  <label>Credit Limit</label>
                  <input type="number" step="0.01" class="form-control" name="credit_limit" value="{{ old('credit_limit', $member->credit_limit) }}" placeholder="Enter Credit Limit">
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
