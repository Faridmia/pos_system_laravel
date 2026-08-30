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

Route::middleware(['web'])->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'logout_admin'])->name('admin.logout');
});

Route::middleware(['web', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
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
});

