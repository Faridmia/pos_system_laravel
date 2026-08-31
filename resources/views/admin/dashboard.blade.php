@extends('admin.layouts.app')

@section('style')
<!-- jsVectorMap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJ5+RoOs1k/9F3x3e30B580rE963uK1FzT0u749T=" crossorigin="anonymous">
@endsection

@section('content')
<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard v1</h3>
        </div>
        <div class="col-sm-6 text-end">
          @if(Auth::user()->branch_id === null)
          <form action="{{ route('admin.dashboard') }}" method="GET" class="d-inline-block">
              <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 200px;">
                  <option value="">All Branches</option>
                  @foreach($branches as $branch)
                      <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                          {{ $branch->name }}
                      </option>
                  @endforeach
              </select>
          </form>
          @else
          <span class="badge bg-primary fs-6">{{ Auth::user()->branch->name ?? 'Assigned Branch' }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <!-- Info boxes -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box text-bg-primary" style="background-color: #17a2b8 !important; color: #fff !important;">
            <div class="inner">
              <h3>{{ $total_sales }}</h3>
              <p>Total Orders</p>
            </div>
            <i class="small-box-icon bi bi-cart"></i>
            <a href="{{ route('admin.sale.list') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>
        
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box text-bg-success">
            <div class="inner">
              <h3>{{ $total_products }}</h3>
              <p>Total Products</p>
            </div>
            <i class="small-box-icon bi bi-bar-chart-fill"></i>
            <a href="{{ route('admin.product.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>
        
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box text-bg-warning">
            <div class="inner">
              <h3>{{ $total_members }}</h3>
              <p>Total Members</p>
            </div>
            <i class="small-box-icon bi bi-person-plus-fill"></i>
            <a href="{{ route('admin.member.list') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>
        
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box text-bg-danger">
            <div class="inner">
              <h3>${{ number_format($total_expenses, 2) }}</h3>
              <p>Total Expenses</p>
            </div>
            <i class="small-box-icon bi bi-pie-chart-fill"></i>
            <a href="{{ route('admin.expense.list') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-6 mt-3">
          <!-- small box -->
          <div class="small-box text-bg-secondary">
            <div class="inner">
              <h3>${{ number_format($total_wallets, 2) }}</h3>
              <p>Total Wallets</p>
            </div>
            <i class="small-box-icon bi bi-wallet2"></i>
            <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>

        <div class="col-lg-3 col-6 mt-3">
          <!-- small box -->
          <div class="small-box text-bg-info" style="color: #fff !important;">
            <div class="inner">
              <h3>{{ $total_suppliers }}</h3>
              <p>Total Suppliers</p>
            </div>
            <i class="small-box-icon bi bi-truck"></i>
            <a href="{{ route('admin.supplier.list') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
              More info <i class="bi bi-link-45deg"></i>
            </a>
          </div>
        </div>

      </div>
      <!-- /.row -->

      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-bar-chart-line-fill me-1"></i>
                        Product Selling Value
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="productBarChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>

            <!-- TABLE: LATEST SALES -->
            <div class="card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Recent Sales</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table m-0">
                        <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Member</th>
                            <th>Status</th>
                            <th>Total Amount</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($recent_sales as $sale)
                        <tr>
                            <td><a href="{{ route('admin.sale.details', $sale->id) }}">{{ $sale->id }}</a></td>
                            <td>{{ !empty($sale->member) ? $sale->member->name_member : 'Walk-in' }}</td>
                            <td>
                                @if($sale->accepted == 'Yes')
                                    <span class="badge text-bg-success">Accepted</span>
                                @else
                                    <span class="badge text-bg-warning">Pending</span>
                                @endif
                            </td>
                            <td>
                            <div class="sparkbar" data-color="#00a65a" data-height="20">${{ number_format($sale->total_price, 2) }}</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">No Record Found</td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                    </div>
                </div>
                <div class="card-footer clearfix">
                    <a href="{{ route('admin.sale.list') }}" class="btn btn-sm btn-secondary float-end">View All Sales</a>
                </div>
            </div>
        </section>

        <!-- right col -->
        <section class="col-lg-5 connectedSortable">
            <!-- Map card -->
            <div class="card text-white" style="background-color: #007bff;">
                <div class="card-header border-0">
                    <h3 class="card-title text-white">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        Sales Value
                    </h3>
                </div>
                <div class="card-body">
                    <div id="world-map" style="height: 250px; width: 100%;"></div>
                </div>
                <!-- /.card-body-->
                <div class="card-footer bg-transparent">
                    <div class="row">
                        <div class="col-4 text-center">
                            <div id="sparkline-1"><i class="bi bi-graph-up text-white fs-3"></i></div>
                            <div class="text-white">Visitors</div>
                        </div>
                        <div class="col-4 text-center">
                            <div id="sparkline-2"><i class="bi bi-activity text-white fs-3"></i></div>
                            <div class="text-white">Online</div>
                        </div>
                        <div class="col-4 text-center">
                            <div id="sparkline-3"><i class="bi bi-graph-up-arrow text-white fs-3"></i></div>
                            <div class="text-white">Sales</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </div>
    </div>
  </div>
</main>
@endsection

@section('script')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- jsVectorMap -->
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js" integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js" integrity="sha256-XPpPaZlU8S/HWf7FZLpiB9214OSSp0OaBhu73551YKI=" crossorigin="anonymous"></script>

<script>
    // ----- BAR CHART -----
    const ctx = document.getElementById('productBarChart').getContext('2d');
    
    // Data from Controller
    const labels = {!! json_encode($chart_labels) !!};
    const data = {!! json_encode($chart_data) !!};

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Selling prices: $',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // ----- WORLD MAP -----
    const visitorsData = {
        US: 398, // USA
        SA: 400, // Saudi Arabia
        CA: 1000, // Canada
        DE: 500, // Germany
        FR: 760, // France
        CN: 300, // China
        AU: 700, // Australia
        BR: 600, // Brazil
        IN: 800, // India
        GB: 320, // Great Britain
        RU: 3000, // Russia
        BD: 1200  // Bangladesh (Demo Data)
    }

    const map = new jsVectorMap({
        selector: '#world-map',
        map: 'world',
        backgroundColor: 'transparent',
        regionStyle: {
            initial: {
                fill: 'rgba(255, 255, 255, 0.7)',
                stroke: 'rgba(255, 255, 255, 1)',
                strokeWidth: 1.5
            },
            hover: {
                fill: 'rgba(255, 255, 255, 1)',
            }
        },
        series: {
            regions: [{
                values: visitorsData,
                scale: ['#ffffff', '#0154ad'],
                normalizeFunction: 'polynomial'
            }]
        },
    });
</script>
@endsection