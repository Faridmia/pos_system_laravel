@extends('admin.layouts.app')
@section('content')
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Add New Member</h3>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <form action="{{ route('admin.member.store') }}" method="post">
              {{ csrf_field() }}
              <div class="card-body">
                <div class="form-group mb-3">
                  <label>Code Member <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="code_member" value="{{ old('code_member', $code_member) }}" required placeholder="Enter Code">
                  <div style="color:red">{{ $errors->first('code_member') }}</div>
                </div>
                
                <div class="form-group mb-3">
                  <label>Name Member <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="name_member" value="{{ old('name_member') }}" required placeholder="Enter Name">
                  <div style="color:red">{{ $errors->first('name_member') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Telephone</label>
                  <input type="text" class="form-control" name="telefone" value="{{ old('telefone') }}" placeholder="Enter Telephone">
                  <div style="color:red">{{ $errors->first('telefone') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Email</label>
                  <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="Enter Email">
                  <div style="color:red">{{ $errors->first('email') }}</div>
                </div>

                <div class="form-group mb-3">
                  <label>Customer Group</label>
                  <select class="form-control" name="customer_group_id">
                    <option value="">Select Group</option>
                    @foreach($customer_groups as $group)
                      <option value="{{ $group->id }}" {{ old('customer_group_id') == $group->id ? 'selected' : '' }}>{{ $group->name }} ({{ $group->discount_percent }}% Discount)</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group mb-3">
                  <label>Credit Limit</label>
                  <input type="number" step="0.01" class="form-control" name="credit_limit" value="{{ old('credit_limit', 0) }}" placeholder="Enter Credit Limit">
                </div>

                <div class="form-group mb-3">
                  <label>Initial Due Balance</label>
                  <input type="number" step="0.01" class="form-control" name="due_balance" value="{{ old('due_balance', 0) }}" placeholder="Enter Initial Due">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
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
