<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/bootstrap.php';
function check(bool $condition,string $message): void {if(!$condition){fwrite(STDERR,"FAIL: $message\n");exit(1);}echo "PASS: $message\n";}
$v=cleanInput(['mode'=>'safari','experience'=>'overnight-camel-safari','start'=>'2027-01-02','guests'=>'2']);
check(validateEnquiry($v,'2027-01-01')===[],'Valid safari');
check(validateEnquiry(array_replace($v,['mode'=>'stay','end'=>'2027-01-03']),'2027-01-01')===[],'Valid stay');
check(validateEnquiry(array_replace($v,['mode'=>'combined','end'=>'2027-01-03']),'2027-01-01')===[],'Valid combined');
check(validateEnquiry(array_replace($v,['mode'=>'tour']),'2027-01-01')===[],'Valid tour');
foreach([['start'=>'2027-02-30'],['start'=>'2026-12-31'],['guests'=>'1.5'],['guests'=>'31'],['mode'=>'bad'],['experience'=>'bad'],['mode'=>'stay','end'=>'2027-01-02']] as $bad)check(validateEnquiry(array_replace($v,$bad),'2027-01-01')!==[],'Reject '.json_encode($bad));
check(cleanInput(['guests'=>['2']])['guests']==='','Reject array input');
check(str_starts_with(enquiryDraft($v)['href'],'mailto:'.CONTACT_EMAIL.'?'),'Published email handoff');
check(str_contains(enquiryDraft($v)['message'],'Please confirm availability'),'No false confirmation');
check(e('<script>')==='&lt;script&gt;','Escape dynamic input');


$recordInput=bookingFields(array_replace($v,['name'=>'QA Traveller','email'=>'qa@example.invalid','nonce'=>str_repeat('a',32)]));
check(bookingErrors($recordInput,'2027-01-01')===[],'Valid booking request');
check(bookingErrors(array_replace($recordInput,['email'=>"bad\r\nBcc: other@example.invalid"]),'2027-01-01')!==[],'Reject header injection');
$dir=sys_get_temp_dir().'/wanderlust-test-'.bin2hex(random_bytes(5));putenv('WANDERLUST_DATA_DIR='.$dir);
$db=bookingDb();$record=bookingRecord($db,$recordInput);$duplicate=bookingRecord($db,$recordInput);
check($record['new']&&!$duplicate['new']&&$record['reference']===$duplicate['reference'],'Durable idempotent booking');
$attempts=0;notifyBooking($db,$record,function()use(&$attempts){$attempts++;return 'accepted';},function()use(&$attempts){$attempts++;return 'failed';});
notifyBooking($db,$duplicate,function()use(&$attempts){$attempts++;return 'accepted';});
$row=$db->query('SELECT email_state,whatsapp_state FROM bookings')->fetch(PDO::FETCH_ASSOC);
check($attempts===2&&$row===['email_state'=>'accepted','whatsapp_state'=>'failed'],'Notification states and duplicate protection');
$payload=whatsappPayload($record,'919999999999','booking_request','en');
check($payload['type']==='template'&&count($payload['template']['components'][0]['parameters'])===4&&!str_contains(json_encode($payload),'qa@example.invalid'),'WhatsApp template without guest contact details');
$db=null;unlink($dir.'/bookings.sqlite');rmdir($dir);putenv('WANDERLUST_DATA_DIR');

ob_start();nomadPoster('desert','Illustration');$poster=ob_get_clean();check(str_contains($poster,'poster-art'),'Nomad poster rendering');

$routes=routes();check(count($routes)===26+count(approvedRooms()),'Base public routes plus approved rooms');
foreach($routes as $path=>$route)check(is_file(dirname(__DIR__).'/views/pages/'.$route['view'].'.php'),'Template exists: '.$path);
check(array_values(mainNavigation())===['About us','Stay','Food','Safari','Tours','Blog','Contact us'],'Exact owner-requested primary navigation');
foreach(footerLinks() as $path=>$label)check(isset($routes[$path]),'Footer route exists: '.$path);

require __DIR__.'/staff.php';

require __DIR__.'/safety.php';

check(array_keys(safariFacts())===array_keys(catalogue()),'Every safari has practical facts');

require __DIR__.'/website.php';

require __DIR__.'/content-launch.php';

check(preg_match('~^/assets/css/base\\.css\\?v=[a-f0-9]{12}$~',assetUrl('/assets/css/base.css'))===1,'Static asset versioning');

require __DIR__.'/commercial.php';

require __DIR__.'/stabilization.php';

require __DIR__.'/launch-preflight.php';
