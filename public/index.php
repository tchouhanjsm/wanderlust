<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/views.php';
require_once dirname(__DIR__).'/app/booking.php';
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Robots-Tag: noindex, nofollow');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH)?:'/';
$method=$_SERVER['REQUEST_METHOD']??'GET';
$path=$path==='/'?'/':rtrim($path,'/').'/';
$routes=['/'=>['Guest house & desert safaris','Explore Jaisalmer accommodation and desert journeys.'],'/safaris/'=>['Desert safaris','Choose a camel safari in the Thar Desert.'],'/stay/'=>['Accommodation','Enquire about staying in Jaisalmer.'],'/packages/'=>['Stay and safari','Coordinate a city stay and desert journey.'],'/tours/'=>['Local tours','Explore cultural and sightseeing tours in Jaisalmer.'],'/contact/'=>['Contact','Contact Wanderlust in Jaisalmer.'],'/enquiry/'=>['Enquire','Prepare a direct booking enquiry.']];
$detail=null;$slug='';
foreach(catalogue() as $key=>$p){$routes['/safaris/'.$key.'/']=[$p[1],$p[3]];if($path==='/safaris/'.$key.'/'){$detail=$p;$slug=$key;}}
if(!in_array($method,['GET','HEAD'],true)&&!($path==='/enquiry/'&&$method==='POST')){http_response_code(405);header('Allow: '.($path==='/enquiry/'?'GET, HEAD, POST':'GET, HEAD'));exit('Method not allowed');}
$v=bookingFields($method==='POST'?$_POST:$_GET);$errors=[];$receipt=null;
if($path==='/enquiry/'){
 header('Cache-Control: no-store');
 session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','use_strict_mode'=>true]);
 $_SESSION['csrf']??=bin2hex(random_bytes(32));
 if($method==='POST'){
  if(!hash_equals($_SESSION['csrf'],$v['csrf'])){$errors[]='Your form session expired. Please try again.';http_response_code(403);}
  else{
   $errors=bookingErrors($v,today());
   if($errors)http_response_code(422);
   else{
    $recent=array_filter($_SESSION['submissions']??[],fn($time)=>$time>time()-600);
    if(count($recent)>=5&&!isset($recent[$v['nonce']])){$errors[]='Too many requests. Please try again later or contact us directly.';http_response_code(429);}
    else{
     try{$db=bookingDb();$record=bookingRecord($db,$v);}
     catch(Throwable){$errors[]='We could not save your request. Please try again or contact us directly.';http_response_code(503);}
     if(isset($record)){
      $_SESSION['submissions']=$recent+[$v['nonce']=>time()];$_SESSION['receipt']=['reference'=>$record['reference']];
      session_write_close();
      try{notifyBooking($db,$record);}catch(Throwable){error_log('Booking notification processing failed: '.$record['reference']);}
      header('Location: /enquiry/?received=1',true,303);exit;
     }
    }
   }
  }
 }
 if($method!=='POST'&&isset($_GET['received']))$receipt=$_SESSION['receipt']??null;
 $v['csrf']=$_SESSION['csrf'];if(!preg_match('/^[a-f0-9]{32}$/D',$v['nonce']))$v['nonce']=bin2hex(random_bytes(16));
 session_write_close();
}
if(!isset($routes[$path])){http_response_code(404);layoutStart('Page not found','Return to Wanderlust.',$path);intro('404','A little off the trail.','Return to the homepage to find your next journey.');echo '<div class="wrap section">';linkTo('/','Back to homepage','button');echo '</div>';layoutEnd();exit;}
$theme=$path==='/'?previewTheme($_GET['theme']??null):'shizuka';
layoutStart($routes[$path][0],$routes[$path][1],$path,$theme);
if($path==='/'){if($theme==='shizuka')home();else themeHome($theme);if(isset($_GET['theme']))themeSwitcher($theme);}
elseif($detail){intro($detail[2],$detail[0],$detail[1]);?><section class="wrap section detail"><div><p class="lede"><?= e($detail[3]) ?></p><h2>Your journey</h2><ol class="itinerary"><?php foreach($detail[4] as $stop): ?><li><?= e($stop) ?></li><?php endforeach; ?></ol><p>Confirm timing, inclusions and arrangements directly before booking.</p></div><aside class="booking-panel"><?php kicker('Direct enquiry'); ?><h2>Make it your journey.</h2><p>Rates and availability on enquiry.</p><?php linkTo(urlEnquiry('safari',$slug),'Enquire about this safari','button'); ?><p><?php linkTo('/safaris/','Compare other safaris','textlink'); ?></p></aside></section><?php crossSell();}
elseif($path==='/safaris/'){intro('Explore','The desert, at your pace.','Choose a sunset, overnight, longer or private journey.');echo '<section class="wrap section">';productList();echo '</section>';crossSell();}
elseif($path==='/stay/'){intro('Stay','A home in the Golden City.','Enquire about accommodation options for your visit to Jaisalmer.');?><section class="wrap section local"><div><h2>Make Jaisalmer your base.</h2><p class="lede">Share your dates and guest count to discuss suitable rooms and rates.</p><?php linkTo(urlEnquiry('stay'),'Enquire about a stay','button'); ?></div><aside class="booking-panel"><h2>Stay, then explore.</h2><p>Discover a desert safari to complement your stay.</p><?php linkTo('/safaris/','Explore safaris','textlink'); ?></aside></section><?php crossSell(true);}
elseif($path==='/packages/'){intro('Stay + explore','Two worlds, one journey.','Arrange accommodation and desert travel together.');?><section class="wrap section local"><div><h2>One enquiry.<br>More possibilities.</h2><p>Tell us your stay dates and preferred safari. We will confirm what can be arranged.</p><?php linkTo(urlEnquiry('combined'),'Plan a combined journey','button'); ?></div><div><p><?php linkTo('/stay/','Explore accommodation','textlink'); ?></p><p><?php linkTo('/safaris/','Compare safaris','textlink'); ?></p></div></section><?php }
elseif($path==='/tours/'){intro('Discover Jaisalmer','Beyond the dunes.','Ask about sightseeing, cultural tours and visits to desert villages.');?><section class="wrap section local"><div><h2>Travel your way.</h2><p>Discuss your interests, time and preferred itinerary with the local team.</p><?php linkTo(urlEnquiry('tour'),'Enquire about a tour','button'); ?></div><aside class="booking-panel"><h2>Prefer the desert?</h2><?php linkTo('/safaris/','Explore camel safaris','textlink'); ?></aside></section><?php }
elseif($path==='/contact/'){intro('Contact','Let’s plan your journey.','Speak directly to Wanderlust about dates and preferences.');?><section class="wrap section local"><div><h2>Find Wanderlust.</h2><p>Artist Colony, near Sunset Point<br>Jaisalmer, Rajasthan 345001</p><p><?php linkTo('tel:'.CONTACT_PHONE,CONTACT_PHONE_DISPLAY,'textlink'); ?></p><p><?php linkTo('mailto:'.CONTACT_EMAIL,CONTACT_EMAIL,'textlink'); ?></p></div><?php linkTo('/enquiry/','Prepare an enquiry','button'); ?></section><?php }
else {intro('Direct enquiries','Your journey starts here.','Choose your dates and travel preferences. We confirm availability personally.');enquiryForm($v,$errors,$receipt);}
layoutEnd();
