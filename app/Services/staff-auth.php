<?php
declare(strict_types=1);
function staffConfig(): ?array {
    $user=getenv('WANDERLUST_STAFF_USER')?:'';$hash=getenv('WANDERLUST_STAFF_PASSWORD_HASH')?:'';
    if($user===''||strlen($user)>100||!password_get_info($hash)['algo'])return null;
    return ['user'=>$user,'hash'=>$hash,'fingerprint'=>hash('sha256',$user."\0".$hash)];
}
function staffSecureTransport(): bool {
    return (!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')||
        (PHP_SAPI==='cli-server'&&in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true));
}
function staffSession(): void {
    session_name('wanderlust_staff');
    if(!session_start(['cookie_path'=>'/staff/','cookie_httponly'=>true,'cookie_samesite'=>'Strict',
        'cookie_secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','use_strict_mode'=>true]))throw new RuntimeException('Staff session unavailable');
    $_SESSION['csrf']??=bin2hex(random_bytes(32));
}
function staffAuthorized(array $cfg): bool {
    $now=time();
    return isset($_SESSION['auth'],$_SESSION['last'],$_SESSION['issued'])&&
        is_string($_SESSION['auth'])&&hash_equals($cfg['fingerprint'],$_SESSION['auth'])&&
        is_int($_SESSION['last'])&&is_int($_SESSION['issued'])&&$_SESSION['last']<=$now&&$_SESSION['issued']<=$now&&
        $now-$_SESSION['last']<=1800&&$now-$_SESSION['issued']<=28800;
}
function staffLoginAllowed(PDO $db,string $ip,int $now): bool {
    // Persistent per-source and global limits, reserved before verifying a password.
    $keys=['source:'.hash('sha256',$ip),'global'];$limits=[5,40];
    $db->exec('BEGIN IMMEDIATE');
    try{
        $s=$db->prepare('DELETE FROM staff_login_attempts WHERE expires<=?');$s->execute([$now]);
        foreach($keys as $i=>$key){
            $s=$db->prepare('SELECT attempts FROM staff_login_attempts WHERE bucket=?');$s->execute([$key]);
            if((int)$s->fetchColumn()>=$limits[$i]){$db->exec('ROLLBACK');return false;}
        }
        foreach($keys as $key){
            $s=$db->prepare('INSERT INTO staff_login_attempts(bucket,attempts,expires) VALUES(?,1,?) ON CONFLICT(bucket) DO UPDATE SET attempts=attempts+1');$s->execute([$key,$now+900]);
        }
        $db->exec('COMMIT');return true;
    }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
function staffLogin(PDO $db,array $cfg,string $user,string $password): bool {
    if(!staffLoginAllowed($db,$_SERVER['REMOTE_ADDR']??'unknown',time()))return false;
    $valid=password_verify($password,$cfg['hash']);
    if(!$valid||!hash_equals($cfg['user'],$user))return false;
    if(!session_regenerate_id(true))return false;
    $_SESSION=['auth'=>$cfg['fingerprint'],'issued'=>time(),'last'=>time(),'csrf'=>bin2hex(random_bytes(32))];
    return true;
}
function staffLogout(): void {
    $_SESSION=[];
    $p=session_get_cookie_params();setcookie(session_name(),'',time()-3600,$p['path'],$p['domain'],$p['secure'],$p['httponly']);
    session_destroy();
}
function staffCsrf(): bool {return isset($_POST['csrf'])&&is_string($_POST['csrf'])&&hash_equals($_SESSION['csrf'],$_POST['csrf']);}
function staffString(array $values,string $key,int $max=2000): string {
    return isset($values[$key])&&is_string($values[$key])?substr($values[$key],0,$max):'';
}
