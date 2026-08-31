<?php
$controllers = [
    'AdminController',
    'BarcodeController',
    'BranchController',
    'BrandController',
    'CashierShiftController',
    'CategoryController',
    'CouponController',
    'CustomerGroupController',
    'CustomerPaymentController',
    'DashboardController',
    'ExpenseController',
    'InventoryController',
    'LoyaltyPointController',
    'MemberController',
    'PosController',
    'ProductController',
    'ProfileController',
    'PromotionController',
    'PurchaseController',
    'PurchaseDetailController',
    'PurchaseOrderController',
    'PurchaseReturnController',
    'RoleController',
    'SaleController',
    'SaleDetailController',
    'SalesReturnController',
    'SupplierController',
    'SupplierPaymentController',
    'UnitController'
];

$all_methods = [];
foreach($controllers as $file) {
    $content = file_get_contents('app/Http/Controllers/Admin/'.$file.'.php');
    preg_match_all('/public function ([a-zA-Z0-9_]+)/', $content, $matches);
    if(!empty($matches[1])) {
        foreach($matches[1] as $method) {
            if(!in_array($method, ['__construct'])) {
                $all_methods[] = $file . '@' . $method;
            }
        }
    }
}
echo "Controller Methods:\n";
echo implode("\n", $all_methods);
