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
sort($routes_in_views);

$routes_in_web = [];
$web_content = file_get_contents('routes/web.php');
preg_match_all("/->name\('([^']+)'\)/", $web_content, $matches);
if(!empty($matches[1])) {
    $routes_in_web = $matches[1];
}

$missing = array_diff($routes_in_views, $routes_in_web);
echo "Routes used in views but missing from web.php:\n";
echo implode("\n", $missing);
