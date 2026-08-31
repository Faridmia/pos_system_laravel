@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Inventory Dashboard</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info shadow">
                        <div class="inner" style="color: white !important;">
                            <h3 style="color: white !important;">{{ $totalProducts }}</h3>
                            <p style="color: white !important;">Total Products</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-boxes" style="color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <a href="{{ route('admin.product.index') }}" class="small-box-footer" style="color: white !important;">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success shadow">
                        <div class="inner" style="color: white !important;">
                            <h3 style="color: white !important;">${{ number_format($totalStockValuation, 2) }}</h3>
                            <p style="color: white !important;">Stock Valuation</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave" style="color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <a href="{{ route('admin.inventory.valuation') }}" class="small-box-footer" style="color: white !important;">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning shadow">
                        <div class="inner" style="color: #343a40 !important;">
                            <h3 style="color: #343a40 !important;">{{ $lowStockCount }}</h3>
                            <p style="color: #343a40 !important;">Low Stock Items</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle" style="color: rgba(0,0,0,0.15);"></i>
                        </div>
                        <a href="{{ route('admin.inventory.alerts') }}" class="small-box-footer" style="color: #343a40 !important;">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger shadow">
                        <div class="inner" style="color: white !important;">
                            <h3 style="color: white !important;">{{ $outOfStockCount }}</h3>
                            <p style="color: white !important;">Out of Stock Items</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times-circle" style="color: rgba(255,255,255,0.8);"></i>
                        </div>
                        <a href="{{ route('admin.inventory.alerts') }}" class="small-box-footer" style="color: white !important;">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card shadow-sm">
                        <div class="card-header border-0 bg-white">
                            <h3 class="card-title font-weight-bold">Recent Stock Movements</h3>
                            <div class="card-tools">
                                <a href="{{ route('admin.inventory.history') }}" class="btn btn-sm btn-primary">View All History</a>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-striped table-valign-middle">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Product</th>
                                        <th>Movement Type</th>
                                        <th>Quantity Change</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentMovements as $move)
                                    <tr>
                                        <td>{{ $move->created_at->format('d M Y, h:i A') }}</td>
                                        <td><strong>{{ $move->product ? $move->product->name_product : 'Unknown' }}</strong></td>
                                        <td>
                                            @if($move->movement_type == 'in')
                                                <span class="badge bg-success px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-down mr-1"></i> Stock In</span>
                                            @elseif($move->movement_type == 'out')
                                                <span class="badge bg-danger px-2 py-1" style="font-size: 14px;"><i class="fas fa-arrow-up mr-1"></i> Stock Out</span>
                                            @elseif($move->movement_type == 'adjustment')
                                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 14px;"><i class="fas fa-edit mr-1"></i> Adjustment</span>
                                            @elseif($move->movement_type == 'opening')
                                                <span class="badge bg-primary px-2 py-1" style="font-size: 14px;"><i class="fas fa-flag mr-1"></i> Opening</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($move->quantity > 0)
                                                <span class="text-success font-weight-bold">+{{ $move->quantity }}</span>
                                            @else
                                                <span class="text-danger font-weight-bold">{{ $move->quantity }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <img src="{{ $move->user ? $move->user->getProfilePicUrl() : url('upload/no_image.png') }}" alt="User Image" class="img-circle img-size-32 mr-2" style="width:32px; height:32px;">
                                            {{ $move->user ? $move->user->name : 'System' }}
                                        </td>
                                    </tr>
                                    @endforeach
                                    @if($recentMovements->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center py-4">No recent stock movements found.</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
