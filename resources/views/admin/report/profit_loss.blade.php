@extends('admin.layouts.app')

@section('style')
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
    display: block;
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
  .premium-card h3, .premium-card h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 5px;
    letter-spacing: -1px;
    color: #fff !important;
  }
  .premium-card p {
    font-size: 1rem;
    font-weight: 500;
    margin-bottom: 0;
    opacity: 0.9;
    color: rgba(255,255,255,0.8) !important;
  }
  .premium-icon-wrapper {
    width: 70px;
    height: 70px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    backdrop-filter: blur(5px);
  }
  .grad-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
  .grad-success { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
  .grad-warning { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
  .grad-danger { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); }
  .grad-secondary { background: linear-gradient(135deg, #858796 0%, #60616f 100%); }
</style>
@endsection

@section('content')
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Profit & Loss Report</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">
              P&L Report
            </li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
        <!-- Filter Form -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('admin.report.profit_loss') }}" method="GET">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">From Date</label>
                            <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">To Date</label>
                            <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel"></i> Filter Report
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Profit & Loss Summary Cards -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="premium-card grad-success h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-uppercase fw-bold" style="font-size: 0.9rem;">Total Sales</p>
                            <h2>${{ number_format($totalSales, 2) }}</h2>
                            <p style="font-size: 0.85rem; margin-top: 10px;">Total revenue generated from sales.</p>
                        </div>
                        <div class="premium-icon-wrapper">
                            <i class="bi bi-cart-check"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="premium-card grad-danger h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-uppercase fw-bold" style="font-size: 0.9rem;">Cost of Goods Sold (COGS)</p>
                            <h2>${{ number_format($cogs, 2) }}</h2>
                            <p style="font-size: 0.85rem; margin-top: 10px;">Total purchase cost of the items sold.</p>
                        </div>
                        <div class="premium-icon-wrapper">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="premium-card grad-warning h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-uppercase fw-bold" style="font-size: 0.9rem;">Gross Profit</p>
                            <h3>${{ number_format($grossProfit, 2) }}</h3>
                            <p style="font-size: 0.85rem; margin-top: 10px;">Sales - COGS</p>
                        </div>
                        <div class="premium-icon-wrapper">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="premium-card grad-secondary h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-uppercase fw-bold" style="font-size: 0.9rem;">Total Expenses</p>
                            <h3>${{ number_format($totalExpenses, 2) }}</h3>
                            <p style="font-size: 0.85rem; margin-top: 10px;">Operating expenses & others</p>
                        </div>
                        <div class="premium-icon-wrapper">
                            <i class="bi bi-graph-down-arrow"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="premium-card {{ $netProfit >= 0 ? 'grad-primary' : 'grad-danger' }} h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 text-uppercase fw-bold" style="font-size: 0.9rem;">Net {{ $netProfit >= 0 ? 'Profit' : 'Loss' }}</p>
                            <h3>${{ number_format($netProfit, 2) }}</h3>
                            <p style="font-size: 0.85rem; margin-top: 10px;">Gross Profit - Expenses {{ $totalReturns > 0 ? '- Returns' : '' }}</p>
                        </div>
                        <div class="premium-icon-wrapper">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        @if($totalReturns > 0)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Note: A total of <strong>${{ number_format($totalReturns, 2) }}</strong> in Sales Returns was also deducted from the Net Profit.
        </div>
        @endif

    </div>
  </div>
</main>
@endsection
