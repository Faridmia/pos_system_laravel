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

$web_content = file_get_contents('routes/web.php');

$missing_methods = [];
foreach($controllers as $file) {
    $content = file_get_contents('app/Http/Controllers/Admin/'.$file.'.php');
    preg_match_all('/public function ([a-zA-Z0-9_]+)/', $content, $matches);
    if(!empty($matches[1])) {
        foreach($matches[1] as $method) {
            if(!in_array($method, ['__construct'])) {
                // Check if web.php contains this class and method pair
                $pattern = '/' . $file . '::class,\s*\'?' . $method . '\'?/';
                if(!preg_match($pattern, $web_content)) {
                    $missing_methods[] = $file . '@' . $method;
                }
            }
        }
    }
}
echo implode("\n", $missing_methods);
