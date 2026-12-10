<?php
declare(strict_types=1);
require_once __DIR__.'/enquiry.php';
function bookingDb(): PDO {
 $dir=getenv('WANDERLUST_DATA_DIR')?:dirname(__DIR__).'/storage';
 if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Storage unavailable');
 $real=realpath($dir);$public=realpath(dirname(__DIR__).'/public');
 if(!$real||!$public||$real===$public||str_starts_with($real,$public.DIRECTORY_SEPARATOR))throw new RuntimeException('Unsafe storage directory');
 $file=$real.'/bookings.sqlite';if(is_link($file))throw new RuntimeException('Unsafe database');
 $db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);chmod($file,0600);$db->exec('PRAGMA busy_timeout=5000');
 $db->exec("CREATE TABLE IF NOT EXISTS bookings (reference TEXT PRIMARY KEY, nonce TEXT UNIQUE NOT NULL, created_at TEXT NOT NULL, details TEXT NOT NULL, email_state TEXT NOT NULL DEFAULT 'pending', whatsapp_state TEXT NOT NULL DEFAULT 'pending')");
 return $db;
}
function bookingFields(array $data): array {
 $v=cleanInput($data);
 foreach(['name'=>120,'email'=>254,'phone'=>40,'notes'=>1000,'nonce'=>64,'csrf'=>64,'website'=>100] as $key=>$max)$v[$key]=isset($data[$key])&&is_string($data[$key])?trim(substr($data[$key],0,$max)):'';
 return $v;
}
function bookingErrors(array $v,string $day): array {
 $errors=validateEnquiry($v,$day);
 if($v['name']===''||preg_match('/[\x00-\x1F\x7F]/',$v['name']))$errors[]='Enter your name.';
 if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid email address.';
 if($v['phone']!==''&&!preg_match('/^\+?[0-9 ()-]{7,30}$/D',$v['phone']))$errors[]='Enter a valid telephone number including country code.';
 if(!preg_match('/^[a-f0-9]{32}$/D',$v['nonce']))$errors[]='Reload the form and try again.';
 if($v['website']!=='')$errors[]='Unable to process this request.';
 return $errors;
}
function bookingRecord(PDO $db,array $v): array {
 $details=array_intersect_key($v,array_flip(['mode','experience','start','end','guests','name','email','phone','notes']));
 if(!in_array($v['mode'],['stay','combined'],true))$details['end']='';
 if(!in_array($v['mode'],['safari','combined'],true))$details['experience']='flexible';
 $ref='WL-'.strtoupper(bin2hex(random_bytes(8)));
 $s=$db->prepare('INSERT OR IGNORE INTO bookings(reference,nonce,created_at,details) VALUES(?,?,?,?)');$s->execute([$ref,$v['nonce'],gmdate('c'),json_encode($details,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE)]);
 if($s->rowCount()===1)return ['reference'=>$ref,'details'=>$details,'new'=>true];
 $s=$db->prepare('SELECT reference,details FROM bookings WHERE nonce=?');$s->execute([$v['nonce']]);$row=$s->fetch(PDO::FETCH_ASSOC);
 if(!$row)throw new RuntimeException('Unable to persist request');
 return ['reference'=>$row['reference'],'details'=>json_decode($row['details'],true,512,JSON_THROW_ON_ERROR),'new'=>false];
}
function notificationMessage(array $record): string {
 $v=$record['details'];return 'Booking request '.$record['reference']."\nStatus: Pending manual confirmation\nName: ".$v['name']."\nEmail: ".$v['email']."\nPhone: ".$v['phone']."\n".enquiryDraft($v)['message']."\nNotes: ".$v['notes'];
}
function sendBookingEmail(array $record): string {
 $from=getenv('WANDERLUST_MAIL_FROM')?:'';$to=getenv('WANDERLUST_MAIL_TO')?:CONTACT_EMAIL;
 if(!filter_var($from,FILTER_VALIDATE_EMAIL)||!filter_var($to,FILTER_VALIDATE_EMAIL))return 'not_configured';
 return @mail($to,'Wanderlust booking request '.$record['reference'],notificationMessage($record),['From'=>$from,'Reply-To'=>$record['details']['email'],'Content-Type'=>'text/plain; charset=UTF-8'])?'accepted':'failed';
}
function whatsappPayload(array $record,string $to,string $template,string $language): array {
 $v=$record['details'];return ['messaging_product'=>'whatsapp','to'=>$to,'type'=>'template','template'=>['name'=>$template,'language'=>['code'=>$language],'components'=>[['type'=>'body','parameters'=>array_map(fn($t)=>['type'=>'text','text'=>$t],[$record['reference'],$v['mode'],$v['start'],(string)$v['guests']])]]]];
}
function sendBookingWhatsApp(array $record): string {
 $token=getenv('WA_ACCESS_TOKEN')?:'';$id=getenv('WA_PHONE_NUMBER_ID')?:'';$to=getenv('WA_STAFF_RECIPIENT')?:'';$template=getenv('WA_BOOKING_TEMPLATE')?:'';$lang=getenv('WA_TEMPLATE_LANGUAGE')?:'en';$version=getenv('WA_GRAPH_VERSION')?:'';
 if(!$token||!preg_match('/^[0-9]+$/D',$id)||!preg_match('/^[1-9][0-9]{7,14}$/D',$to)||!preg_match('/^[a-z0-9_]+$/D',$template)||!preg_match('/^[a-z]{2,3}(?:_[A-Z]{2})?$/D',$lang)||!preg_match('/^v[0-9]+\.[0-9]+$/D',$version)||!function_exists('curl_init'))return 'not_configured';
 $ch=curl_init('https://graph.facebook.com/'.$version.'/'.$id.'/messages');
 curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>8,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$token,'Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode(whatsappPayload($record,$to,$template,$lang),JSON_THROW_ON_ERROR),CURLOPT_FOLLOWLOCATION=>false]);
 $body=curl_exec($ch);$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
 if($body===false||$status>=500||$status===0)return 'unknown';
 if($status<200||$status>=300)return 'failed';
 $parsed=json_decode($body,true);return !empty($parsed['messages'][0]['id'])?'accepted':'unknown';
}
function notifyBooking(PDO $db,array $record,?callable $email=null,?callable $wa=null): void {
 if(!$record['new'])return;
 foreach(['email_state'=>$email??'sendBookingEmail','whatsapp_state'=>$wa??'sendBookingWhatsApp'] as $column=>$send){
  $s=$db->prepare("UPDATE bookings SET $column='sending' WHERE reference=? AND $column='pending'");$s->execute([$record['reference']]);if($s->rowCount()!==1)continue;
  try{$state=$send($record);if(!in_array($state,['accepted','failed','unknown','not_configured'],true))$state='unknown';}catch(Throwable){$state='unknown';}
  $s=$db->prepare("UPDATE bookings SET $column=? WHERE reference=?");$s->execute([$state,$record['reference']]);
 }
}
