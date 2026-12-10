<?php
declare(strict_types=1);
function dispatch(): void {
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
if(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')header('Strict-Transport-Security: max-age=31536000');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
$rawPath=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$path=$rawPath;
$method=$_SERVER['REQUEST_METHOD']??'GET';
$path=$path==='/'?'/':rtrim($path,'/').'/';
header('X-Robots-Tag: '.pageRobots($path));
if(($redirect=publicRedirect($rawPath,$_SERVER['QUERY_STRING']??'',$method))!==null){header('Location: '.$redirect,true,301);return;}
if(in_array($path,['/robots.txt/','/sitemap.xml/'],true)){
 if(!in_array($method,['GET','HEAD'],true)){http_response_code(405);header('Allow: GET, HEAD');return;}
 if($path==='/robots.txt/'){header('Content-Type: text/plain; charset=utf-8');echo robotsText();return;}
 if(!indexingEnabled()){http_response_code(404);header('Content-Type: text/plain; charset=utf-8');echo 'Sitemap unavailable in preview';return;}
 header('X-Robots-Tag: noindex');header('Content-Type: application/xml; charset=utf-8');echo sitemapXml();return;
}
if($method==='POST'&&(int)($_SERVER['CONTENT_LENGTH']??0)>16384){http_response_code(413);exit('Request too large');}
if(str_starts_with($path,'/staff/')){
  try{staffDispatch($path,$method);}catch(Throwable){error_log('Staff workspace operation failed');http_response_code(503);staffRender('error',['message'=>'The operation could not be completed. Reload the workspace or contact your administrator.']);}return;
}
$routes=routes();
 if(!in_array($method,['GET','HEAD'],true)&&!($path==='/enquiry/'&&$method==='POST')){http_response_code(405);header('Allow: '.($path==='/enquiry/'?'GET, HEAD, POST':'GET, HEAD'));exit('Method not allowed');}
 if(!isset($routes[$path])){http_response_code(404);renderPage(['title'=>'Page not found','description'=>'Return to Wanderlust.','view'=>'not-found'],$path);return;}
 $context=$path==='/enquiry/'?bookingContext($method):[];
 renderPage($routes[$path],$path,$context);
}
