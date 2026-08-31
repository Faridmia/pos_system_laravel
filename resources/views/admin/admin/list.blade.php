@extends('admin.layouts.app')
@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Users</h1>
                </div>
                <div class="col-sm-6" style="text-align: right;">
                    <ol class="breadcrumb float-sm-right" style="justify-content: flex-end;">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>
                    <a href="{{ route('admin.admin.add') }}" class="btn btn-primary float-sm-right text-right" >Add User</a>
                </div>
            </div>
        </div>
    </section>
    
    <div class="container-fluid">
        <!-- Search Card -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Search Users</h3>
            </div>
            <div class="card-body">
                <form method="get" action="">
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label>ID</label>
                            <input type="text" name="id" class="form-control" value="{{ request()->id }}" placeholder="ID">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ request()->name }}" placeholder="Name">
                        </div>
                        <div class="col-md-3 form-group">
                            <label>Email</label>
                            <input type="text" name="email" class="form-control" value="{{ request()->email }}" placeholder="Email">
                        </div>
                        <div class="col-md-3 form-group d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">Search</button>
                            <a href="{{ route('admin.admin.list') }}" class="btn btn-success">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
       
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Users List</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped" role="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Wallets</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($getRecord as $value)
                            <tr class="align-middle">
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->name }}</td>
                                <td>
                                    {{ $value->email }} 
                                </td>
                                <td>
                                    @if($value->getRoleNames()->isNotEmpty())
                                        @foreach($value->getRoleNames() as $roleName)
                                            <span class="badge bg-primary">{{ $roleName }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-secondary">No Role</span>
                                    @endif
                                </td>
                                <td>{{ $value->wallets }}</td>
                                <td>
                                    {{ date('d-m-Y H:i:s', strtotime($value->created_at)) }}
                                </td>
                                <td>
                                    {{ date('d-m-Y H:i:s', strtotime($value->updated_at)) }}
                                </td>
                                <td>
                                    <a href="{{ url('admin/admin/wallets/' . $value->id) }}" class="btn btn-sm btn-warning">Wallets</a>
                                    <a href="{{ route('admin.admin.pdf_single', $value->id) }}" class="btn btn-sm btn-info text-white">PDF</a>
                                    <a href="{{ route('admin.admin.edit', $value->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('admin.admin.delete', $value->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this admin?')">Delete</a>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-primary bg-light">No Record Found</td>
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