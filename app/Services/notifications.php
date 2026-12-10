<?php
declare(strict_types=1);
function notificationMessage(array $record): string {
 $v=$record['details'];return 'Booking request '.$record['reference']."\nStatus: Pending manual confirmation\nName: ".$v['name']."\nEmail: ".$v['email']."\nPhone: ".$v['phone']."\n".enquiryDraft($v)['message']."\nNotes: ".$v['notes'];
}
function sendBookingEmail(array $record): string {
 $from=getenv('WANDERLUST_MAIL_FROM')?:'';$to=getenv('WANDERLUST_MAIL_TO')?:CONTACT_EMAIL;
 if(!filter_var($from,FILTER_VALIDATE_EMAIL)||!filter_var($to,FILTER_VALIDATE_EMAIL))return 'not_configured';
 return @mail($to,'Wanderlust booking request '.$record['reference'],notificationMessage($record),['From'=>$from,'Reply-To'=>$record['details']['email'],'Content-Type'=>'text/plain; charset=UTF-8'])?'accepted':'failed';
}
function whatsappPayload(array $record,string $to,string $template,string $language): array {
 $v=$record['details'];return ['messaging_product'=>'whatsapp','to'=>$to,'type'=>'template','template'=>['name'=>$template,'language'=>['code'=>$language],'components'=>[['type'=>'body','parameters'=>array_map(fn($t)=>['type'=>'text','text'=>$t],[$record['reference'],$v['mode'],($v['mode']==='combined'&&!empty($v['safari_date'])?$v['start'].' to '.$v['end'].'; safari '.$v['safari_date']:$v['start']),(string)$v['guests']])]]]];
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
