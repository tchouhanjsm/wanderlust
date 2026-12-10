<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
$checks=[];
function preflightAdd(array &$checks,string $id,string $state,string $detail): void {
 $checks[]=['id'=>$id,'state'=>$state,'detail'=>$detail];
}
$runtime=PHP_VERSION_ID>=80300&&extension_loaded('pdo_sqlite')&&extension_loaded('curl');
preflightAdd($checks,'php_runtime',$runtime?'pass':'fail',$runtime?'PHP 8.3+ with PDO SQLite and cURL available.':'PHP 8.3+, PDO SQLite and cURL are required.');
$routes=routes();$titles=[];$routeIssues=[];
foreach($routes as $path=>$route){
 if(!is_file(dirname(__DIR__).'/views/pages/'.$route['view'].'.php'))$routeIssues[]=$path.' template missing';
 if(trim($route['title'])===''||trim($route['description'])===''||isset($titles[$route['title']]))$routeIssues[]=$path.' metadata missing or duplicate';
 $titles[$route['title']]=true;
}
preflightAdd($checks,'route_templates',$routeIssues?'fail':'pass',$routeIssues?implode('; ',$routeIssues):count($routes).' public routes have templates and distinct titles.');
$assetIssues=[];
foreach(['/assets/css/base.css','/assets/css/marketing.css','/assets/css/booking.css','/assets/css/responsive.css','/assets/css/editorial.css','/assets/js/site.js','/assets/brand-mark.svg'] as $path){
 try{assetUrl($path);}catch(Throwable){$assetIssues[]=$path;}
}
preflightAdd($checks,'static_assets',$assetIssues?'fail':'pass',$assetIssues?implode(', ',$assetIssues):'Required static assets exist.');
$critical=['home/hero','home/stay','stay/hero','brand/social'];
foreach(array_keys(catalogue()) as $slug)$critical[]='safaris/'.$slug.'/hero';
$missing=array_values(array_filter($critical,fn($slot)=>photoAsset($slot)===null));
$invalid=[];$known=photographySlots();foreach(array_keys(approvedPhotography()) as $slot)if(!isset($known[$slot])||photoAsset($slot)===null)$invalid[]=$slot;
preflightAdd($checks,'approved_photographs',$invalid?'fail':($missing?'blocked':'pass'),$invalid?'Invalid manifest slots: '.implode(', ',$invalid):($missing?'Owner-approved assets needed: '.implode(', ',$missing):'All priority photographic slots validated; rights still require owner approval.'));
$invalidRooms=[];foreach(roomEntries() as $slug=>$entry)if(is_array($entry)&&($entry['approved']??false)===true&&!isset(approvedRooms()[$slug]))$invalidRooms[]=(string)$slug;
preflightAdd($checks,'approved_room_data',$invalidRooms?'fail':(approvedRooms()?'pass':'blocked'),$invalidRooms?'Invalid approved categories: '.implode(', ',$invalidRooms):(approvedRooms()?count(approvedRooms()).' validated categories; owner must still verify their facts.':'No approved room categories. Public enquiry-only accommodation page remains available.'));
$data=getenv('WANDERLUST_DATA_DIR')?:dirname(__DIR__).'/storage';$real=realpath($data);$public=realpath(dirname(__DIR__).'/public');
$safe=$real&&$public&&!is_link($data)&&is_dir($real)&&$real!==$public&&!str_starts_with($real,$public.DIRECTORY_SEPARATOR)&&(fileperms($real)&0077)===0&&is_writable($real);
preflightAdd($checks,'private_storage',$real?($safe?'pass':'fail'):'blocked',$safe?'Existing private writable data directory (path not disclosed).':($real?'Storage is unsafe or unwritable; correct before accepting enquiries.':'Persistent private storage not yet provisioned; no directory created by this check.'));
$mail=filter_var(getenv('WANDERLUST_MAIL_FROM')?:'',FILTER_VALIDATE_EMAIL)&&filter_var(getenv('WANDERLUST_MAIL_TO')?:CONTACT_EMAIL,FILTER_VALIDATE_EMAIL);
$wa=(bool)getenv('WA_ACCESS_TOKEN')&&preg_match('/^[0-9]+$/D',getenv('WA_PHONE_NUMBER_ID')?:'')&&preg_match('/^[1-9][0-9]{7,14}$/D',getenv('WA_STAFF_RECIPIENT')?:'')&&preg_match('/^[a-z0-9_]+$/D',getenv('WA_BOOKING_TEMPLATE')?:'')&&preg_match('/^v[0-9]+\.[0-9]+$/D',getenv('WA_GRAPH_VERSION')?:'');
preflightAdd($checks,'notification_configuration',($mail||$wa)?'review':'blocked',($mail||$wa)?'At least one notification configuration appears present; delivery must be verified on staging.':'No complete staff notification configuration detected. Verify email or WhatsApp before launch.');
preflightAdd($checks,'canonical_origin',canonicalOrigin()?'pass':'blocked',canonicalOrigin()?'Explicit HTTPS origin configured.':'Configure the verified production HTTPS origin before launch.');
preflightAdd($checks,'indexing',indexingEnabled()?'review':'pass',indexingEnabled()?'Indexing is enabled. Confirm this is the approved production host.':'Preview indexing is disabled.');
foreach([
 'room_information'=>'Owner must approve actual room categories, capacities, facilities and accommodation photos.',
 'policy_approval'=>'Owner must approve cancellation, refund, payment and privacy terms including retention.',
 'legacy_urls'=>'Obtain a legacy URL export, map exact relevant redirects and test the production host.',
 'hosting_and_delivery'=>'Verify HTTPS, public-only document root, protected data, live contact and enquiry delivery.',
 'visual_and_accessibility_acceptance'=>'Review actual photos, mobile and desktop layouts, manual accessibility, real-device performance and final content.',
 'launch_authorization'=>'Obtain explicit owner authorization before enabling public indexing.'
] as $id=>$detail)preflightAdd($checks,$id,'review',$detail);
$counts=array_count_values(array_column($checks,'state'));$report=['routes'=>count($routes),'indexing_enabled'=>indexingEnabled(),'engineering_failures'=>$counts['fail']??0,'blocked'=>$counts['blocked']??0,'manual_reviews'=>$counts['review']??0,'checks'=>$checks,'note'=>'Read-only checklist, not production certification. No live requests, provider messages or database writes.'];
echo json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR).PHP_EOL;
if(in_array('--strict',$argv,true)&&array_filter($checks,fn($c)=>$c['state']!=='pass'))exit(1);
if(array_filter($checks,fn($c)=>$c['state']==='fail'))exit(1);
