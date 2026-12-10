<?php
declare(strict_types=1);
function bookingContext(string $method): array {
$v=bookingFields($method==='POST'?$_POST:$_GET);$errors=[];$receipt=null;
{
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
return compact('v','errors','receipt');
}
