@extends('admin.layouts.app')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Customer Group</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <form action="{{ route('admin.customer_group.update', $group->id) }}" method="post">
                        @csrf
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label>Group Name <span style="color:red">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name', $group->name) }}" required placeholder="Enter Group Name">
                                <div style="color:red">{{ $errors->first('name') }}</div>
                            </div>
                            
                            <div class="form-group mb-3">
                                <label>Discount Percentage (%)</label>
                                <input type="number" step="0.01" class="form-control" name="discount_percent" value="{{ old('discount_percent', $group->discount_percent) }}" placeholder="Enter Discount Percentage">
                                <div style="color:red">{{ $errors->first('discount_percent') }}</div>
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
