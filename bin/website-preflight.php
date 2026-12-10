<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
$checks=[];
function preflightAdd(array &$checks,string $id,string $state,string $detail): void {
 $checks[]=['id'=>$id,'state'=>$state,'detail'=>$detail];
}
$routes=routes();$titles=[];$routeIssues=[];
foreach($routes as $path=>$route){
 if(!is_file(dirname(__DIR__).'/views/pages/'.$route['view'].'.php'))$routeIssues[]=$path.' template missing';
 if(trim($route['title'])===''||trim($route['description'])===''||isset($titles[$route['title']]))$routeIssues[]=$path.' metadata missing or duplicate';
 $titles[$route['title']]=true;
}
preflightAdd($checks,'route_templates',$routeIssues?'fail':'pass',$routeIssues?implode('; ',$routeIssues):count($routes).' public routes have templates and distinct titles.');
$assetIssues=[];
foreach(['/assets/css/base.css','/assets/css/marketing.css','/assets/css/booking.css','/assets/css/responsive.css','/assets/js/site.js','/assets/brand-mark.svg','/assets/fonts/dm-sans.woff2','/assets/fonts/instrument-serif.woff2','/assets/fonts/instrument-serif-italic.woff2'] as $path){
 try{assetUrl($path);}catch(Throwable){$assetIssues[]=$path;}
}
preflightAdd($checks,'static_assets',$assetIssues?'fail':'pass',$assetIssues?implode(', ',$assetIssues):'Required static assets exist.');
$critical=['home/hero','home/stay','safaris/hero','stay/hero','brand/social'];
foreach(array_keys(catalogue()) as $slug)$critical[]='safaris/'.$slug.'/hero';
$missing=array_values(array_filter($critical,fn($slot)=>photoAsset($slot)===null));
$invalid=[];foreach(array_keys(approvedPhotography()) as $slot)if(photoAsset($slot)===null)$invalid[]=$slot;
preflightAdd($checks,'approved_photographs',$invalid?'fail':($missing?'blocked':'pass'),$invalid?'Invalid manifest slots: '.implode(', ',$invalid):($missing?'Owner-approved assets needed: '.implode(', ',$missing):'All priority photographic slots validated; rights still require owner approval.'));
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
$report=['routes'=>count($routes),'indexing_enabled'=>indexingEnabled(),'checks'=>$checks,'note'=>'Read-only checklist, not production certification. No live requests, provider messages or database writes.'];
echo json_encode($report,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR).PHP_EOL;
if(in_array('--strict',$argv,true)&&array_filter($checks,fn($c)=>$c['state']!=='pass'))exit(1);
if(array_filter($checks,fn($c)=>$c['state']==='fail'))exit(1);
