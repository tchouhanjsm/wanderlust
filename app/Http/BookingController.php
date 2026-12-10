<?php
declare(strict_types=1);
function bookingContext(string $method): array {
 // Public GET links carry trip preferences only, never contact details or request tokens.
 $query=array_intersect_key($_GET,array_flip(['mode','experience','start','end','guests','safari_date','stay_position','notes']));
 $v=bookingFields($method==='POST'?$_POST:$query);$errors=[];$receipt=null;
 header('Cache-Control: no-store, private, max-age=0');
 if(!session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','use_strict_mode'=>true])){
  http_response_code(503);$v['csrf']='';$v['nonce']='';return ['v'=>$v,'errors'=>['Booking form temporarily unavailable. Contact us directly.'],'receipt'=>null];
 }
 $_SESSION['csrf']??=bin2hex(random_bytes(32));
 $now=time();$_SESSION['request_tokens']=requestTokens($_SESSION['request_tokens']??[],$now);
 $validToken=requestTokenValid($_SESSION['request_tokens'],$v['nonce'],$now);
 if($method==='POST'){
  if(!hash_equals($_SESSION['csrf'],$v['csrf'])||!$validToken){
   $errors[]='Your form session expired. Please try again.';http_response_code(403);
  }else{
   $errors=bookingErrors($v,today());
   if($errors)http_response_code(422);
   else{
    $recent=array_filter($_SESSION['submissions']??[],fn($time)=>$time>$now-600);
    try{
     $db=bookingDb();
     $retry=isset($recent[$v['nonce']]);
     if(!$retry&&(count($recent)>=5||!publicRequestAllowed($db,$_SERVER['REMOTE_ADDR']??'unknown',$now))){
      $errors[]='Too many requests. Please try again later or contact us directly.';http_response_code(429);header('Retry-After: 600');
     }else $record=bookingRecord($db,$v);
    }catch(DomainException){
     $errors[]='This request was already submitted with different details. Review your changes and submit a new request if needed.';http_response_code(409);$validToken=false;
    }catch(Throwable){
     $errors[]='We could not save your request. Please try again or contact us directly.';http_response_code(503);
    }
    if(isset($record)){
     $_SESSION['submissions']=$recent+[$v['nonce']=>$now];$_SESSION['receipt']=['reference'=>$record['reference']];
     session_write_close();
     $notificationStart=hrtime(true);
     try{notifyBooking($db,$record);}catch(Throwable){error_log('Booking notification processing failed: '.$record['reference']);}
     $elapsed=(int)((hrtime(true)-$notificationStart)/1000000);if($elapsed>=1000)error_log('Booking notification processing duration_ms='.$elapsed);
     header('Location: /enquiry/?received=1',true,303);exit;
    }
   }
  }
 }
 if($method!=='POST'&&isset($_GET['received']))$receipt=$_SESSION['receipt']??null;
 $v['csrf']=$_SESSION['csrf'];
 if($method!=='POST'||!$validToken)$v['nonce']=issueRequestToken($_SESSION['request_tokens'],$now);
 session_write_close();
 return compact('v','errors','receipt');
}
