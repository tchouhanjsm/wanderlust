<?php
declare(strict_types=1);
function staffRedirect(string $path): never {header('Location: '.$path,true,303);exit;}
function staffRender(string $view,array $context=[]): void {
    require dirname(__DIR__,2).'/views/staff/layout.php';
}
function staffDispatch(string $path,string $method): void {
    header('Cache-Control: no-store, private, max-age=0');
    header('Referrer-Policy: no-referrer');
    if(!in_array($method,['GET','HEAD','POST'],true)){http_response_code(405);header('Allow: GET, HEAD, POST');return;}
    $cfg=staffConfig();
    if(!$cfg||!staffSecureTransport()){http_response_code(503);staffRender('unavailable');return;}
    staffSession();
    $isLogin=$path==='/staff/login/';
    if(!$isLogin&&!staffAuthorized($cfg)){staffRedirect('/staff/login/');}
    if($method==='POST'&&!staffCsrf()){http_response_code(403);staffRender('error',['message'=>'Form expired. Reload the page and try again.']);return;}
    if($isLogin){
        if(staffAuthorized($cfg))staffRedirect('/staff/');
        $error='';
        if($method==='POST'){
            try{$ok=staffLogin(operationsDb(),$cfg,staffString($_POST,'username',100),staffString($_POST,'password',1024));}
            catch(Throwable){$ok=false;}
            if($ok)staffRedirect('/staff/');
            http_response_code(401);$error='Login unsuccessful. Check your credentials or try again later.';
        }
        staffRender('login',compact('error'));return;
    }
    $_SESSION['last']=time();
    if($path==='/staff/logout/'){
        if($method!=='POST'){http_response_code(405);header('Allow: POST');return;}
        staffLogout();staffRedirect('/staff/login/');
    }
    try{$db=operationsDb();}catch(Throwable){http_response_code(503);staffRender('error',['message'=>'Booking storage unavailable. Contact the administrator.']);return;}
    if($path==='/staff/'){
        if($method==='POST'){
            $_SESSION['staff_filter']=['status'=>staffString($_POST,'status',20),'query'=>trim(staffString($_POST,'q',120))];
            staffRedirect('/staff/');
        }
        if(isset($_GET['reset']))unset($_SESSION['staff_filter']);
        $status=$_SESSION['staff_filter']['status']??'';$query=$_SESSION['staff_filter']['query']??'';
        $page=max(1,min(10001,(int)staffString($_GET,'page',8)));
        $rows=reservationList($db,$status,$query,$page);$more=count($rows)>50;if($more)array_pop($rows);
        staffRender('dashboard',compact('rows','status','query','page','more'));return;
    }
    if($path==='/staff/calendar/'){
        if($method==='POST'){http_response_code(405);header('Allow: GET, HEAD');return;}
        $month=staffString($_GET,'month',7);
        if(!preg_match('/^\d{4}-\d{2}$/D',$month)||!validDate($month.'-01'))$month=substr(today(),0,7);
        $days=reservationCalendar($db,$month);$first=new DateTimeImmutable($month.'-01');
        staffRender('calendar',compact('days','month','first'));return;
    }
    if($path==='/staff/new/'){
        $_SESSION['manual_nonce']??=bin2hex(random_bytes(16));
        $v=bookingFields($method==='POST'?$_POST:[]);$source=staffString($_POST,'source',20)?:'phone';$errors=[];
        if($method==='POST'){
            $errors=manualReservationErrors($v,today());
            if(!in_array($source,['phone','email','whatsapp','walk-in','other'],true))$errors[]='Choose a booking source.';
            if(!hash_equals($_SESSION['manual_nonce'],$v['nonce']))$errors[]='Form expired. Please reload.';
            if(!$errors){
                try{$r=reservationCreateManual($db,$v,$source);unset($_SESSION['manual_nonce']);staffRedirect('/staff/booking/?ref='.rawurlencode($r['reference']));}
                catch(DomainException){$errors[]='This form was already used with different details. Reload and try again.';$_SESSION['manual_nonce']=bin2hex(random_bytes(16));}
            }
            http_response_code(422);
        }
        $v['nonce']=$_SESSION['manual_nonce'];staffRender('new',compact('v','source','errors'));return;
    }
    if($path==='/staff/booking/'){
        $ref=staffString($_GET,'ref',32);
        if(!preg_match('/^WL-[A-F0-9]{16}$/D',$ref)||!($row=reservationGet($db,$ref))){http_response_code(404);staffRender('error',['message'=>'Booking not found.']);return;}
        $error='';
        if($method==='POST'){
            $version=staffString($_POST,'version',12);$status=staffString($_POST,'status',20);$note=trim(staffString($_POST,'note',2001));
            if(ctype_digit($version)&&reservationUpdate($db,$ref,(int)$version,$status,$note,staffString($_POST,'checked',1)==='1'))staffRedirect('/staff/booking/?ref='.rawurlencode($ref).'&saved=1');
            http_response_code(409);$error='Not saved. Check availability confirmation, note length and current status. Reload if another staff session changed this booking.';
            $row=reservationGet($db,$ref);
        }
        $history=reservationHistory($db,$ref);staffRender('booking',compact('row','history','error'));return;
    }
    http_response_code(404);staffRender('error',['message'=>'Staff page not found.']);
}
