@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Customer Groups</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <a href="{{ route('admin.customer_group.create') }}" class="btn btn-primary float-sm-right" >Add Group</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        @include('admin.layouts._message')
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Customer Groups List</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Discount (%)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($getRecord as $value)
                            <tr class="align-middle">
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->name }}</td>
                                <td>{{ $value->discount_percent }}%</td>
                                <td>
                                    <a href="{{ route('admin.customer_group.edit', $value->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('admin.customer_group.delete', $value->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this group?')">Delete</a>    
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-primary bg-light">No Record Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
