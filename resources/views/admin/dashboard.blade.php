@extends('admin.layouts.app')

@section('style')
<!-- jsVectorMap -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" integrity="sha256-+uGLJ5+RoOs1k/9F3x3e30B580rE963uK1FzT0u749T=" crossorigin="anonymous">
<style>
  /* Premium Dashboard Styling */
  .premium-card {
    border-radius: 16px;
    padding: 24px;
    color: #fff;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    display: block;
    text-decoration: none;
    z-index: 1;
  }
  .premium-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
  }
  .premium-card::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
    z-index: -1;
  }
  .premium-card h3 {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 5px;
    letter-spacing: -1px;
  }
  .premium-card p {
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 0;
    opacity: 0.9;
  }
  .premium-icon-wrapper {
    width: 60px;
    height: 60px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    backdrop-filter: blur(5px);
  }
  .grad-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
  .grad-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
  .grad-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
  .grad-danger { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); }
  .grad-info { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); }
  .grad-secondary { background: linear-gradient(135deg, #858796 0%, #60616f 100%); }
  
  .premium-chart-card {
    border: none;
    border-radius: 16px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.04);
  }
  .premium-chart-card .card-header {
    background-color: transparent;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    padding: 20px 24px;
  }
  .premium-chart-card .card-title {
    font-weight: 700;
    color: #495057;
  }
</style>
@endsection

@section('content')
<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Business Overview</h3>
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
      <div class="row mb-4">
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="{{ route('admin.sale.list') }}" class="premium-card grad-primary">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Orders</p>
                <h3>{{ $total_sales }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-cart3"></i>
              </div>
            </div>
          </a>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="{{ route('admin.product.index') }}" class="premium-card grad-success">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Products</p>
                <h3>{{ $total_products }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-box-seam"></i>
              </div>
            </div>
          </a>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="{{ route('admin.member.list') }}" class="premium-card grad-warning">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Members</p>
                <h3>{{ $total_members }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-people"></i>
              </div>
            </div>
          </a>
        </div>
        
        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="{{ route('admin.expense.list') }}" class="premium-card grad-danger">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Expenses</p>
                <h3>${{ number_format($total_expenses, 2) }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-graph-down-arrow"></i>
              </div>
            </div>
          </a>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="#" class="premium-card grad-secondary">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Wallets</p>
                <h3>${{ number_format($total_wallets, 2) }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-wallet2"></i>
              </div>
            </div>
          </a>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
          <a href="{{ route('admin.supplier.list') }}" class="premium-card grad-info">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p>Total Suppliers</p>
                <h3>{{ $total_suppliers }}</h3>
              </div>
              <div class="premium-icon-wrapper">
                <i class="bi bi-truck"></i>
              </div>
            </div>
          </a>
        </div>

      </div>
      <!-- /.row -->

      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <section class="col-lg-7 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card premium-chart-card mb-4">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-bar-chart-line-fill text-primary me-1"></i>
                        Product Selling Value
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="productBarChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>

            <!-- TABLE: LATEST SALES -->
            <div class="card premium-chart-card">
                <div class="card-header border-transparent">
                    <h3 class="card-title">Recent Sales</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                    <table class="table table-borderless table-hover m-0">
                        <thead class="table-light">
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