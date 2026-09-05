<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::get('/admin', [AuthController::class, 'login_admin'])->name('admin.login');
Route::post('/admin', [AuthController::class, 'auth_login_admin']);

Route::get('/admin/forgot-password', [AuthController::class, 'adminForgotPassword'])->name('admin.forgot');
Route::post('/admin/forgot-password', [AuthController::class, 'adminSendResetLink'])->name('admin.forgot.send');
Route::get('/admin/reset-password/{token}', [AuthController::class, 'adminResetPasswordForm'])->name('admin.reset');
Route::post('/admin/reset-password', [AuthController::class, 'adminResetPasswordUpdate'])->name('admin.reset.update');

Route::middleware(['web'])->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'logout_admin'])->name('admin.logout');
});

Route::middleware(['web', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    
    // Branch Management
    Route::middleware(['permission:manage_users'])->group(function () {
        Route::get('/admin/branches', [\App\Http\Controllers\Admin\BranchController::class, 'index'])->name('admin.branches.index');
        Route::get('/admin/branches/create', [\App\Http\Controllers\Admin\BranchController::class, 'create'])->name('admin.branches.create');
        Route::post('/admin/branches/store', [\App\Http\Controllers\Admin\BranchController::class, 'store'])->name('admin.branches.store');
        Route::get('/admin/branches/edit/{id}', [\App\Http\Controllers\Admin\BranchController::class, 'edit'])->name('admin.branches.edit');
        Route::post('/admin/branches/update/{id}', [\App\Http\Controllers\Admin\BranchController::class, 'update'])->name('admin.branches.update');
        Route::get('/admin/branches/delete/{id}', [\App\Http\Controllers\Admin\BranchController::class, 'delete'])->name('admin.branches.delete');
    });
    Route::middleware(['permission:manage_users'])->group(function () {
        Route::get('/admin/admin/list', [AdminController::class, 'list'])->name('admin.admin.list');
        Route::get('/admin/admin/add', [AdminController::class, 'create'])->name('admin.admin.add');
        Route::post('/admin/admin/add', [AdminController::class, 'store'])->name('admin.admin.store');
        Route::get('/admin/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.admin.edit');
        Route::put('/admin/admin/edit/{id}', [AdminController::class, 'update'])->name('admin.admin.update');
        Route::get('/admin/admin/delete/{id}', [AdminController::class, 'delete'])->name('admin.admin.delete');
        Route::get('/admin/admin/wallets/{id}', [AdminController::class, 'wallets'])->name('admin.admin.wallets');
        Route::post('/admin/admin/wallets/{id}', [AdminController::class, 'walletsUpdate']);

    });

    // Cashier Shifts & Employee Logs (Accessible to all authenticated admins/managers/cashiers)
    Route::get('/admin/shifts/closing-report', [\App\Http\Controllers\Admin\CashierShiftController::class, 'closingReport'])->name('admin.shifts.closing_report');
    Route::get('/admin/shifts/sales-report', [\App\Http\Controllers\Admin\CashierShiftController::class, 'cashierSalesReport'])->name('admin.shifts.sales_report');
    Route::get('/admin/activity-log', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('admin.activity-log.index');

    // Promotions and Coupons under manage_sales
    Route::middleware(['permission:manage_sales'])->group(function () {
        // Promotions
        Route::get('/admin/promotions', [\App\Http\Controllers\Admin\PromotionController::class, 'index'])->name('admin.promotions.index');
        Route::get('/admin/promotions/add', [\App\Http\Controllers\Admin\PromotionController::class, 'add'])->name('admin.promotions.add');
        Route::post('/admin/promotions', [\App\Http\Controllers\Admin\PromotionController::class, 'store'])->name('admin.promotions.store');
        Route::get('/admin/promotions/{id}/edit', [\App\Http\Controllers\Admin\PromotionController::class, 'edit'])->name('admin.promotions.edit');
        Route::put('/admin/promotions/{id}', [\App\Http\Controllers\Admin\PromotionController::class, 'update'])->name('admin.promotions.update');
        Route::get('/admin/promotions/delete/{id}', [\App\Http\Controllers\Admin\PromotionController::class, 'delete'])->name('admin.promotions.delete');

        // Coupons
        Route::get('/admin/coupons', [\App\Http\Controllers\Admin\CouponController::class, 'index'])->name('admin.coupons.index');
        Route::get('/admin/coupons/add', [\App\Http\Controllers\Admin\CouponController::class, 'add'])->name('admin.coupons.add');
        Route::post('/admin/coupons', [\App\Http\Controllers\Admin\CouponController::class, 'store'])->name('admin.coupons.store');
        Route::get('/admin/coupons/{id}/edit', [\App\Http\Controllers\Admin\CouponController::class, 'edit'])->name('admin.coupons.edit');
        Route::put('/admin/coupons/{id}', [\App\Http\Controllers\Admin\CouponController::class, 'update'])->name('admin.coupons.update');
        Route::get('/admin/coupons/delete/{id}', [\App\Http\Controllers\Admin\CouponController::class, 'delete'])->name('admin.coupons.delete');
    });

    // Role Routes
    Route::middleware(['permission:manage_roles'])->group(function () {
        Route::get('/role/list', [App\Http\Controllers\Admin\RoleController::class, 'index'])->name('admin.role.list');
        Route::get('/role/add', [App\Http\Controllers\Admin\RoleController::class, 'create'])->name('admin.role.add');
        Route::post('/role/add', [App\Http\Controllers\Admin\RoleController::class, 'store'])->name('admin.role.store');
        Route::get('/role/edit/{id}', [App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('admin.role.edit');
        Route::put('/role/edit/{id}', [App\Http\Controllers\Admin\RoleController::class, 'update'])->name('admin.role.update');
        Route::get('/role/delete/{id}', [App\Http\Controllers\Admin\RoleController::class, 'delete'])->name('admin.role.delete');
    });
    
    // profile routes
    Route::get('/admin/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('admin.profile');
    Route::post('/admin/profile/update', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('admin.profile.password');

    // member routes
    Route::middleware(['permission:manage_users'])->group(function () {
        Route::get('/admin/member/list', [\App\Http\Controllers\Admin\MemberController::class, 'index'])->name('admin.member.list');
        Route::get('/admin/member/add', [\App\Http\Controllers\Admin\MemberController::class, 'create'])->name('admin.member.add');
        Route::post('/admin/member/store', [\App\Http\Controllers\Admin\MemberController::class, 'store'])->name('admin.member.store');
        Route::get('/admin/member/edit/{id}', [\App\Http\Controllers\Admin\MemberController::class, 'edit'])->name('admin.member.edit');
        Route::post('/admin/member/update/{id}', [\App\Http\Controllers\Admin\MemberController::class, 'update'])->name('admin.member.update');
        Route::get('/admin/member/delete/{id}', [\App\Http\Controllers\Admin\MemberController::class, 'delete'])->name('admin.member.delete');
        Route::post('/admin/member/bulk', [\App\Http\Controllers\Admin\MemberController::class, 'bulkAction'])->name('admin.member.bulk');
    });

    // product ajax routes
    Route::middleware(['permission:manage_products'])->group(function () {
        Route::get('/admin/product', [\App\Http\Controllers\Admin\ProductController::class, 'index'])->name('admin.product.index');
        Route::get('/admin/product/fetch', [\App\Http\Controllers\Admin\ProductController::class, 'fetch'])->name('admin.product.fetch');
        Route::post('/admin/product/store', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('admin.product.store');
        Route::get('/admin/product/edit/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'edit'])->name('admin.product.edit');
        Route::post('/admin/product/update/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'update'])->name('admin.product.update');
        Route::post('/admin/product/delete/{id}', [\App\Http\Controllers\Admin\ProductController::class, 'destroy'])->name('admin.product.destroy');
        Route::post('/admin/product/bulk', [\App\Http\Controllers\Admin\ProductController::class, 'bulkAction'])->name('admin.product.bulk');
        
        // category ajax routes
        Route::get('/admin/category', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('admin.category.index');
        Route::get('/admin/category/fetch', [\App\Http\Controllers\Admin\CategoryController::class, 'fetch'])->name('admin.category.fetch');
        Route::post('/admin/category/store', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('admin.category.store');
        Route::get('/admin/category/edit/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('admin.category.edit');
        Route::post('/admin/category/update/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('admin.category.update');
        Route::post('/admin/category/delete/{id}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('admin.category.destroy');
        Route::post('/admin/category/bulk', [\App\Http\Controllers\Admin\CategoryController::class, 'bulkAction'])->name('admin.category.bulk');
    });

    // supplier routes
    Route::middleware(['permission:manage_purchases'])->group(function () {
        Route::get('/admin/supplier/list', [\App\Http\Controllers\Admin\SupplierController::class, 'index'])->name('admin.supplier.list');
        Route::get('/admin/supplier/add', [\App\Http\Controllers\Admin\SupplierController::class, 'create'])->name('admin.supplier.add');
        Route::post('/admin/supplier/store', [\App\Http\Controllers\Admin\SupplierController::class, 'store'])->name('admin.supplier.store');
        Route::get('/admin/supplier/edit/{id}', [\App\Http\Controllers\Admin\SupplierController::class, 'edit'])->name('admin.supplier.edit');
        Route::post('/admin/supplier/update/{id}', [\App\Http\Controllers\Admin\SupplierController::class, 'update'])->name('admin.supplier.update');
        Route::get('/admin/supplier/delete/{id}', [\App\Http\Controllers\Admin\SupplierController::class, 'delete'])->name('admin.supplier.delete');

    Route::post('/admin/supplier/bulk', [\App\Http\Controllers\Admin\SupplierController::class, 'bulkAction'])->name('admin.supplier.bulk');

    // purchase routes
    Route::get('/admin/purchase/list', [\App\Http\Controllers\Admin\PurchaseController::class, 'index'])->name('admin.purchase.list');
    Route::get('/admin/purchase/add', [\App\Http\Controllers\Admin\PurchaseController::class, 'create'])->name('admin.purchase.add');
    Route::post('/admin/purchase/store', [\App\Http\Controllers\Admin\PurchaseController::class, 'store'])->name('admin.purchase.store');
    Route::get('/admin/purchase/edit/{id}', [\App\Http\Controllers\Admin\PurchaseController::class, 'edit'])->name('admin.purchase.edit');
    Route::post('/admin/purchase/update/{id}', [\App\Http\Controllers\Admin\PurchaseController::class, 'update'])->name('admin.purchase.update');
    Route::get('/admin/purchase/delete/{id}', [\App\Http\Controllers\Admin\PurchaseController::class, 'delete'])->name('admin.purchase.delete');
    Route::post('/admin/purchase/bulk', [\App\Http\Controllers\Admin\PurchaseController::class, 'bulkAction'])->name('admin.purchase.bulk');

        // purchase detail routes
        Route::get('/admin/purchase_detail/list/{purchase_id}', [\App\Http\Controllers\Admin\PurchaseDetailController::class, 'index'])->name('admin.purchase_detail.list');
        Route::post('/admin/purchase_detail/store/{purchase_id}', [\App\Http\Controllers\Admin\PurchaseDetailController::class, 'store'])->name('admin.purchase_detail.store');
        Route::get('/admin/purchase_detail/edit/{id}', [\App\Http\Controllers\Admin\PurchaseDetailController::class, 'edit'])->name('admin.purchase_detail.edit');
        Route::post('/admin/purchase_detail/update/{id}', [\App\Http\Controllers\Admin\PurchaseDetailController::class, 'update'])->name('admin.purchase_detail.update');
        Route::get('/admin/purchase_detail/delete/{id}', [\App\Http\Controllers\Admin\PurchaseDetailController::class, 'delete'])->name('admin.purchase_detail.delete');
    });

    // expense routes
    Route::middleware(['permission:manage_expenses'])->group(function () {
        Route::get('/admin/expense/list', [\App\Http\Controllers\Admin\ExpenseController::class, 'index'])->name('admin.expense.list');
        Route::get('/admin/expense/add', [\App\Http\Controllers\Admin\ExpenseController::class, 'create'])->name('admin.expense.add');
        Route::post('/admin/expense/store', [\App\Http\Controllers\Admin\ExpenseController::class, 'store'])->name('admin.expense.store');
        Route::get('/admin/expense/edit/{id}', [\App\Http\Controllers\Admin\ExpenseController::class, 'edit'])->name('admin.expense.edit');
        Route::post('/admin/expense/update/{id}', [\App\Http\Controllers\Admin\ExpenseController::class, 'update'])->name('admin.expense.update');
        Route::get('/admin/expense/delete/{id}', [\App\Http\Controllers\Admin\ExpenseController::class, 'delete'])->name('admin.expense.delete');
        Route::post('/admin/expense/bulk', [\App\Http\Controllers\Admin\ExpenseController::class, 'bulkAction'])->name('admin.expense.bulk');
    });

    // sale routes
    Route::middleware(['permission:manage_sales'])->group(function () {
        Route::get('/admin/sale/list', [\App\Http\Controllers\Admin\SaleController::class, 'index'])->name('admin.sale.list');
        Route::get('/admin/sale/add', [\App\Http\Controllers\Admin\SaleController::class, 'create'])->name('admin.sale.add');
        Route::post('/admin/sale/store', [\App\Http\Controllers\Admin\SaleController::class, 'store'])->name('admin.sale.store');
        Route::get('/admin/sale/edit/{id}', [\App\Http\Controllers\Admin\SaleController::class, 'edit'])->name('admin.sale.edit');
        Route::post('/admin/sale/update/{id}', [\App\Http\Controllers\Admin\SaleController::class, 'update'])->name('admin.sale.update');
        Route::get('/admin/sale/delete/{id}', [\App\Http\Controllers\Admin\SaleController::class, 'delete'])->name('admin.sale.delete');
        Route::get('/admin/sale/truncate', [\App\Http\Controllers\Admin\SaleController::class, 'truncate'])->name('admin.sale.truncate');
        Route::get('/admin/sale/details/{id}', [\App\Http\Controllers\Admin\SaleController::class, 'details'])->name('admin.sale.details');

        // sale details index route
        Route::get('/admin/sale_detail/list', [\App\Http\Controllers\Admin\SaleDetailController::class, 'index'])->name('admin.sale_detail.list');
        Route::get('/admin/sale_detail/edit/{id}', [\App\Http\Controllers\Admin\SaleDetailController::class, 'edit'])->name('admin.sale_detail.edit');
        Route::post('/admin/sale_detail/update/{id}', [\App\Http\Controllers\Admin\SaleDetailController::class, 'update'])->name('admin.sale_detail.update');
        Route::get('/admin/sale_detail/delete/{id}', [\App\Http\Controllers\Admin\SaleDetailController::class, 'delete'])->name('admin.sale_detail.delete');
    });
    // Settings Routes
    Route::get('/admin/setting', [\App\Http\Controllers\SettingController::class, 'show'])->name('admin.setting.update');
    Route::post('/admin/setting', [\App\Http\Controllers\SettingController::class, 'update']);
    Route::get('/admin/setting/modules', [\App\Http\Controllers\SettingController::class, 'moduleSettings'])->name('admin.setting.modules');
    Route::post('/admin/setting/modules', [\App\Http\Controllers\SettingController::class, 'updateModuleSettings'])->name('admin.setting.modules.update');

    Route::get('/admin/smtp', [\App\Http\Controllers\SmtpSettingController::class, 'show'])->name('admin.smtp.update');
    Route::post('/admin/smtp', [\App\Http\Controllers\SmtpSettingController::class, 'update']);

    // Transactions
    Route::get('/admin/transaction/list', [\App\Http\Controllers\TransactionController::class, 'index'])->name('admin.transaction.list');
    Route::get('/admin/transaction/add', [\App\Http\Controllers\TransactionController::class, 'create'])->name('admin.transaction.add');
    Route::post('/admin/transaction/store', [\App\Http\Controllers\TransactionController::class, 'store'])->name('admin.transaction.store');
    Route::get('/admin/transaction/edit/{id}', [\App\Http\Controllers\TransactionController::class, 'edit'])->name('admin.transaction.edit');
    Route::post('/admin/transaction/update/{id}', [\App\Http\Controllers\TransactionController::class, 'update'])->name('admin.transaction.update');
    Route::get('/admin/transaction/delete/{id}', [\App\Http\Controllers\TransactionController::class, 'delete'])->name('admin.transaction.delete');
    Route::post('/admin/transaction/bulk', [\App\Http\Controllers\TransactionController::class, 'bulkAction'])->name('admin.transaction.bulk');
    Route::get('/admin/transaction/pdf/{id}', [\App\Http\Controllers\TransactionController::class, 'pdfSingle'])->name('admin.transaction.pdf_single');

    // POS
    Route::get('/admin/pos', [\App\Http\Controllers\Admin\PosController::class, 'index'])->name('admin.pos.index');
    Route::post('/admin/pos/store', [\App\Http\Controllers\Admin\PosController::class, 'store'])->name('admin.pos.store');

    // Inventory
    Route::get('/admin/inventory/dashboard', [\App\Http\Controllers\Admin\InventoryController::class, 'dashboard'])->name('admin.inventory.dashboard');
    Route::get('/admin/inventory/ledger', [\App\Http\Controllers\Admin\InventoryController::class, 'ledger'])->name('admin.inventory.ledger');
    Route::get('/admin/inventory/history', [\App\Http\Controllers\Admin\InventoryController::class, 'history'])->name('admin.inventory.history');
    Route::get('/admin/inventory/stock-in', [\App\Http\Controllers\Admin\InventoryController::class, 'stockIn'])->name('admin.inventory.stock_in');
    Route::get('/admin/inventory/stock-out', [\App\Http\Controllers\Admin\InventoryController::class, 'stockOut'])->name('admin.inventory.stock_out');
    Route::get('/admin/inventory/adjustment', [\App\Http\Controllers\Admin\InventoryController::class, 'adjustment'])->name('admin.inventory.adjustment');
    Route::get('/admin/inventory/alerts', [\App\Http\Controllers\Admin\InventoryController::class, 'alerts'])->name('admin.inventory.alerts');
    Route::get('/admin/inventory/valuation', [\App\Http\Controllers\Admin\InventoryController::class, 'valuationReport'])->name('admin.inventory.valuation');
    Route::get('/admin/inventory/opening-stock', [\App\Http\Controllers\Admin\InventoryController::class, 'openingStock'])->name('admin.inventory.opening_stock');
    Route::post('admin/inventory/opening-stock', [\App\Http\Controllers\Admin\InventoryController::class, 'storeOpeningStock']);

    // Batch Reports
    Route::get('admin/inventory/batch-expired', [\App\Http\Controllers\Admin\BatchReportController::class, 'expiredReport'])->name('admin.inventory.batch_expired');
    Route::get('admin/inventory/batch-near-expiry', [\App\Http\Controllers\Admin\BatchReportController::class, 'nearExpiryReport'])->name('admin.inventory.batch_near_expiry');

    // Sales Return
    Route::get('/admin/sales-return', [\App\Http\Controllers\Admin\SalesReturnController::class, 'index'])->name('admin.sales_return.index');
    Route::get('/admin/sales-return/create', [\App\Http\Controllers\Admin\SalesReturnController::class, 'create'])->name('admin.sales_return.create');
    Route::post('/admin/sales-return', [\App\Http\Controllers\Admin\SalesReturnController::class, 'store'])->name('admin.sales_return.store');
    Route::get('/admin/sales-return/report', [\App\Http\Controllers\Admin\SalesReturnController::class, 'report'])->name('admin.sales_return.report');

    // Reports
    Route::get('/admin/report/profit-loss', [\App\Http\Controllers\Admin\ReportController::class, 'profitLoss'])->name('admin.report.profit_loss');

    // Customer Group
    Route::get('/admin/customer-group', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'index'])->name('admin.customer_group.index');
    Route::get('/admin/customer-group/create', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'create'])->name('admin.customer_group.create');
    Route::post('/admin/customer-group', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'store'])->name('admin.customer_group.store');
    Route::get('/admin/customer-group/{id}/edit', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'edit'])->name('admin.customer_group.edit');
    Route::put('/admin/customer-group/{id}', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'update'])->name('admin.customer_group.update');
    Route::delete('/admin/customer-group/{id}', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'destroy'])->name('admin.customer_group.destroy');

    // Loyalty Points
    Route::get('/admin/loyalty/report', [\App\Http\Controllers\Admin\LoyaltyPointController::class, 'report'])->name('admin.loyalty.report');

    // Customer Payments
    Route::get('/admin/customer-payment', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'index'])->name('admin.customer_payment.index');
    Route::post('/admin/customer-payment', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'store'])->name('admin.customer_payment.store');
    Route::get('/admin/customer-payment/pay/{id}', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'pay'])->name('admin.customer_payment.pay');
    Route::get('/admin/customer-payment/ledger/{id}', [\App\Http\Controllers\Admin\CustomerPaymentController::class, 'ledger'])->name('admin.customer_payment.ledger');
    
    // Supplier Payments
    Route::get('/admin/supplier-payment/dues', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'dues'])->name('admin.supplier_payment.dues');
    Route::get('/admin/supplier-payment/history', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'history'])->name('admin.supplier_payment.history');
    Route::get('/admin/supplier-payment/report', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'dueReport'])->name('admin.supplier_payment.due_report');
    Route::post('/admin/supplier-payment/pay', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'pay'])->name('admin.supplier_payment.pay');

    // Purchase Order
    Route::get('/admin/purchase-order', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'index'])->name('admin.purchase_order.list');
    Route::get('/admin/purchase-order/create', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'create'])->name('admin.purchase_order.create');
    Route::post('/admin/purchase-order', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'store'])->name('admin.purchase_order.store');

    // Purchase Return
    Route::get('/admin/purchase-return/list', [\App\Http\Controllers\Admin\PurchaseReturnController::class, 'index'])->name('admin.purchase_return.list');
    Route::get('/admin/purchase-return/create', [\App\Http\Controllers\Admin\PurchaseReturnController::class, 'create'])->name('admin.purchase_return.create');
    Route::post('/admin/purchase-return', [\App\Http\Controllers\Admin\PurchaseReturnController::class, 'store'])->name('admin.purchase_return.store');

    Route::get('/admin/customer-group/delete/{id}', [\App\Http\Controllers\Admin\CustomerGroupController::class, 'delete'])->name('admin.customer_group.delete');

    // Brand, Unit, Barcode
    Route::get('/admin/brand', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('admin.brand.index');
    Route::post('/admin/brand', [\App\Http\Controllers\Admin\BrandController::class, 'store'])->name('admin.brand.store');
    Route::put('/admin/brand/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'update'])->name('admin.brand.update');
    Route::delete('/admin/brand/{id}', [\App\Http\Controllers\Admin\BrandController::class, 'destroy'])->name('admin.brand.destroy');
    Route::get('/admin/unit', [\App\Http\Controllers\Admin\UnitController::class, 'index'])->name('admin.unit.index');
    Route::post('/admin/unit', [\App\Http\Controllers\Admin\UnitController::class, 'store'])->name('admin.unit.store');
    Route::put('/admin/unit/{id}', [\App\Http\Controllers\Admin\UnitController::class, 'update'])->name('admin.unit.update');
    Route::delete('/admin/unit/{id}', [\App\Http\Controllers\Admin\UnitController::class, 'destroy'])->name('admin.unit.destroy');
    Route::get('/admin/barcode', [\App\Http\Controllers\Admin\BarcodeController::class, 'index'])->name('admin.barcode.index');
    
    // Miscellaneous POS Routes
    Route::get('/admin/admin/pdf/{id}', [\App\Http\Controllers\Admin\AdminController::class, 'pdfSingle'])->name('admin.admin.pdf_single');
    Route::post('/admin/barcode/print', [\App\Http\Controllers\Admin\BarcodeController::class, 'print'])->name('admin.barcode.print');
    
    Route::post('/admin/inventory/adjustment', [\App\Http\Controllers\Admin\InventoryController::class, 'storeAdjustment'])->name('admin.inventory.adjustment.store');
    Route::post('/admin/inventory/opening-stock', [\App\Http\Controllers\Admin\InventoryController::class, 'storeOpeningStock'])->name('admin.inventory.opening_stock.store');
    Route::get('/admin/inventory/valuation-report', [\App\Http\Controllers\Admin\InventoryController::class, 'valuationReport'])->name('admin.inventory.valuation_report');
    
    Route::get('/admin/loyalty/history', [\App\Http\Controllers\Admin\LoyaltyPointController::class, 'history'])->name('admin.loyalty.history');
    Route::post('/admin/loyalty/adjust', [\App\Http\Controllers\Admin\LoyaltyPointController::class, 'adjust'])->name('admin.loyalty.adjust');
    
    Route::get('/admin/member/pdf/list', [\App\Http\Controllers\Admin\MemberController::class, 'pdfList'])->name('admin.member.pdf_list');
    Route::get('/admin/member/pdf/{id}', [\App\Http\Controllers\Admin\MemberController::class, 'pdfSingle'])->name('admin.member.pdf_single');
    
    Route::post('/admin/pos/cart/add', [\App\Http\Controllers\Admin\PosController::class, 'addToCart'])->name('admin.pos.cart.add');
    Route::post('/admin/pos/cart/update', [\App\Http\Controllers\Admin\PosController::class, 'updateCart'])->name('admin.pos.cart.update');
    Route::post('/admin/pos/cart/remove', [\App\Http\Controllers\Admin\PosController::class, 'removeCart'])->name('admin.pos.cart.remove');
    Route::post('/admin/pos/cart/discount', [\App\Http\Controllers\Admin\PosController::class, 'applyDiscount'])->name('admin.pos.cart.discount');
    Route::post('/admin/pos/cart/tax', [\App\Http\Controllers\Admin\PosController::class, 'applyTax'])->name('admin.pos.cart.tax');
    Route::post('/admin/pos/cart/apply-coupon', [\App\Http\Controllers\Admin\PosController::class, 'applyCoupon'])->name('admin.pos.cart.apply-coupon');
    Route::post('/admin/pos/cart/evaluate-promotions', [\App\Http\Controllers\Admin\PosController::class, 'evaluatePromotions'])->name('admin.pos.cart.evaluate-promotions');
    Route::post('/admin/pos/cart/hold', [\App\Http\Controllers\Admin\PosController::class, 'holdCart'])->name('admin.pos.cart.hold');
    Route::post('/admin/pos/cart/resume', [\App\Http\Controllers\Admin\PosController::class, 'resumeCart'])->name('admin.pos.cart.resume');
    Route::post('/admin/pos/checkout', [\App\Http\Controllers\Admin\PosController::class, 'checkout'])->name('admin.pos.checkout');
    Route::get('/admin/pos/invoice/{id}', [\App\Http\Controllers\Admin\PosController::class, 'invoice'])->name('admin.pos.invoice');
    Route::get('/admin/pos/quick-view', [\App\Http\Controllers\Admin\PosController::class, 'quickView'])->name('admin.pos.quick_view');
    
    Route::post('/admin/purchase-order/approve/{id}', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'approve'])->name('admin.purchase_order.approve');
    Route::post('/admin/purchase-order/convert/{id}', [\App\Http\Controllers\Admin\PurchaseOrderController::class, 'convertToPurchase'])->name('admin.purchase_order.convert');
    
    Route::get('/admin/purchase-return/show/{id}', [\App\Http\Controllers\Admin\PurchaseReturnController::class, 'show'])->name('admin.purchase_return.show');
    
    Route::post('/admin/sales-return/search', [\App\Http\Controllers\Admin\SalesReturnController::class, 'search'])->name('admin.sales_return.search');
    Route::get('/admin/sales-return/show/{id}', [\App\Http\Controllers\Admin\SalesReturnController::class, 'show'])->name('admin.sales_return.show');
    
    Route::get('/admin/supplier/pdf/list', [\App\Http\Controllers\Admin\SupplierController::class, 'pdfList'])->name('admin.supplier.pdf_list');
    Route::get('/admin/supplier/pdf/{id}', [\App\Http\Controllers\Admin\SupplierController::class, 'pdfSingle'])->name('admin.supplier.pdf_single');
    
    Route::post('/admin/supplier-payment/store', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'storePayment'])->name('admin.supplier_payment.store');
    Route::get('/admin/supplier-payment/ledger/{id}', [\App\Http\Controllers\Admin\SupplierPaymentController::class, 'ledger'])->name('admin.supplier_payment.ledger');
    
    Route::get('/admin/shifts/close', [\App\Http\Controllers\Admin\CashierShiftController::class, 'closeShiftForm'])->name('admin.shifts.close_form');
    Route::post('/admin/shifts/close', [\App\Http\Controllers\Admin\CashierShiftController::class, 'closeShiftSubmit'])->name('admin.shifts.close');
    Route::post('/admin/shifts/open', [\App\Http\Controllers\Admin\CashierShiftController::class, 'openShift'])->name('admin.shifts.open');

});

