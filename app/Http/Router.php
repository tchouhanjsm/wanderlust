<?php
declare(strict_types=1);
function dispatch(): void {
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$method=$_SERVER['REQUEST_METHOD']??'GET';
$path=$path==='/'?'/':rtrim($path,'/').'/';
if(str_starts_with($path,'/staff/')){staffDispatch($path,$method);return;}
$routes=routes();
 if(!in_array($method,['GET','HEAD'],true)&&!($path==='/enquiry/'&&$method==='POST')){http_response_code(405);header('Allow: '.($path==='/enquiry/'?'GET, HEAD, POST':'GET, HEAD'));exit('Method not allowed');}
 if(!isset($routes[$path])){http_response_code(404);renderPage(['title'=>'Page not found','description'=>'Return to Wanderlust.','view'=>'not-found'],$path);return;}
 $context=$path==='/enquiry/'?bookingContext($method):[];
 renderPage($routes[$path],$path,$context);
}
