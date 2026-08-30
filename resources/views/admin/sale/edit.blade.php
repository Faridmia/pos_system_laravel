@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.sale.list') }}" class="btn btn-link">Home / Edit Sales</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-warning" style="border-top-color: #ffc107;">
                    <div class="card-header" style="background-color: white; border-bottom: 1px solid #dee2e6;">
                        <h3 class="card-title">Edit Sales</h3>
                    </div>
                    
                    <form action="{{ route('admin.sale.update', $getRecord->id) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Member Name</label>
                                <div class="col-sm-10">
                                    <select name="member_id" class="form-control" required>
                                        <option value="">Select Member Name</option>
                                        @foreach($members as $member)
                                            <option value="{{ $member->id }}" {{ $getRecord->member_id == $member->id ? 'selected' : '' }}>{{ $member->name_member }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Total Item</label>
                                <div class="col-sm-10">
                                    <input type="number" name="total_item" class="form-control" value="{{ $getRecord->total_item }}" placeholder="Enter Total Item" required>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Total Price</label>
                                <div class="col-sm-10">
                                    <input type="number" step="0.01" name="total_price" class="form-control" value="{{ $getRecord->total_price }}" placeholder="Enter Total Price" required>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Discount</label>
                                <div class="col-sm-10">
                                    <input type="number" step="0.01" name="discount" class="form-control" value="{{ $getRecord->discount }}" placeholder="Enter Discount" required>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Accepted</label>
                                <div class="col-sm-10">
                                    <input type="text" name="accepted" class="form-control" value="{{ $getRecord->accepted }}" required>
                                </div>
                            </div>
                            
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Username</label>
                                <div class="col-sm-10">
                                    <select name="user_id" class="form-control" required style="border: 2px solid #b3d4ff; border-radius: 5px;">
                                        <option value="">Select Username</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ $getRecord->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-white">
                            <button type="submit" class="btn btn-warning">Update</button>
                            <a href="{{ route('admin.sale.list') }}" class="btn btn-primary float-right">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
