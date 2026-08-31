<?php
$routes_in_views = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('resources/views/admin'));
foreach($it as $file) {
    if($file->isFile() && $file->getExtension() == 'php') {
        $content = file_get_contents($file->getPathname());
        preg_match_all("/route\('([^']+)'\)/", $content, $matches);
        if(!empty($matches[1])) {
            $routes_in_views = array_merge($routes_in_views, $matches[1]);
        }
        preg_match_all('/route\("([^"]+)"\)/', $content, $matches);
        if(!empty($matches[1])) {
            $routes_in_views = array_merge($routes_in_views, $matches[1]);
        }
    }
}
$routes_in_views = array_unique($routes_in_views);

$routes_in_web = [];
$web_content = file_get_contents('routes/web.php');
preg_match_all("/->name\('([^']+)'\)/", $web_content, $matches);
if(!empty($matches[1])) {
    $routes_in_web = $matches[1];
}

$missing = array_diff($routes_in_views, $routes_in_web);
sort($missing);

echo "Total used in views: " . count($routes_in_views) . "\n";
echo "Total in web.php: " . count($routes_in_web) . "\n";
echo "Routes used in views but missing from web.php:\n";

foreach($missing as $route) {
    // ignore old template routes
    if(strpos($route, 'admin.blog') !== false) continue;
    if(strpos($route, 'admin.slider') !== false) continue;
    if(strpos($route, 'admin.partner') !== false) continue;
    if(strpos($route, 'admin.team') !== false) continue;
    if(strpos($route, 'admin.testimonial') !== false) continue;
    if(strpos($route, 'admin.shipping') !== false) continue;
    if(strpos($route, 'admin.home_setting') !== false) continue;
    if(strpos($route, 'admin.payment_gateways') !== false) continue;
    if(strpos($route, 'admin.page') !== false) continue;
    if(strpos($route, 'admin.reviews') !== false) continue;
    if(strpos($route, 'admin.contact') !== false) continue;
    if(strpos($route, 'admin.forgot') !== false) continue;
    if(strpos($route, 'admin.reset') !== false) continue;
    if(strpos($route, 'admin.settings.update') !== false) continue; // we use admin.setting.update
    if(strpos($route, 'admin.system_settings.update') !== false) continue;
    if(strpos($route, 'admin.smtp_settings.update') !== false) continue; // we use admin.smtp.update
    
    echo $route . "\n";
}
