<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';

if(count($argv)<3||count($argv)>4||!in_array($argv[2],['preview','live'],true)){
 fwrite(STDERR,"Usage: php bin/website-smoke.php https://your-host preview|live [https://canonical-origin]\n");exit(2);
}
$origin=rtrim($argv[1],'/');$parts=parse_url($origin);
$local=($parts['scheme']??'')==='http'&&in_array($parts['host']??'',['127.0.0.1','localhost'],true);
if(!$parts||(!$local&&($parts['scheme']??'')!=='https')||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||isset($parts['path'])||isset($parts['query'])||isset($parts['fragment'])){
 fwrite(STDERR,"Use an explicit HTTPS origin (loopback HTTP allowed for QA).\n");exit(2);
}
$live=$argv[2]==='live';$canonical=$argv[3]??$origin;
if($live&&!preg_match('~^https://[a-z0-9.-]+\.[a-z]{2,63}$~iD',$canonical)){fwrite(STDERR,"A verified HTTPS canonical origin is required in live mode.\n");exit(2);}
if(!function_exists('curl_init')){fwrite(STDERR,"PHP cURL is required.\n");exit(2);}
function smokeGet(string $origin,string $path,string $cookie=''): array {
 $headers=[];$ch=curl_init($origin.$path);
 curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>12,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS|CURLPROTO_HTTP,CURLOPT_HEADERFUNCTION=>function($ch,string $line)use(&$headers): int{
  if(str_contains($line,':')){[$key,$value]=explode(':',$line,2);$headers[strtolower(trim($key))]=trim($value);}return strlen($line);
 }]);
 if($cookie!=='')curl_setopt($ch,CURLOPT_COOKIE,$cookie);
 $body=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
 return ['status'=>$status,'headers'=>$headers,'body'=>is_string($body)?$body:''];
}
$results=[];
function smokeCheck(array &$results,string $name,bool $ok): void {$results[]=['name'=>$name,'pass'=>$ok];}
foreach(routes() as $path=>$route){
 $r=smokeGet($origin,$path);$h=$r['headers'];$body=$r['body'];$index=$live&&publicIndexablePath($path);
 smokeCheck($results,$path.' status, security headers and robots',$r['status']===200&&($h['x-content-type-options']??'')==='nosniff'&&($h['x-frame-options']??'')==='DENY'&&isset($h['content-security-policy'])&&($h['x-robots-tag']??'')===($index?'index,follow':'noindex,nofollow'));
 smokeCheck($results,$path.' page identity',str_contains($body,'<main id="main"')&&preg_match_all('~<h1(?:\s[^>]*)?>~i',$body)===1&&str_contains($body,e($route['title'].' | Wanderlust Jaisalmer')));
 if($index)smokeCheck($results,$path.' canonical',str_contains($body,'href="'.e($canonical.$path).'"'));
 if($path==='/enquiry/'){
  smokeCheck($results,'Enquiry privacy and form',str_contains($h['cache-control']??'','no-store')&&str_contains($body,'name="csrf"')&&str_contains($body,'name="nonce"'));
  $cookie=$h['set-cookie']??'';$tls=str_starts_with($origin,'https://');
  smokeCheck($results,'Session cookie flags',stripos($cookie,'HttpOnly')!==false&&stripos($cookie,'SameSite=Lax')!==false&&(!$tls||preg_match('/;\s*Secure(?:;|$)/i',$cookie)));
  $pair=explode(';',$cookie,2)[0];$second=$pair!==''?smokeGet($origin,$path,$pair):['status'=>0,'body'=>''];
  preg_match('/name="csrf" value="([a-f0-9]+)"/',$body,$firstToken);preg_match('/name="csrf" value="([a-f0-9]+)"/',$second['body'],$secondToken);
  preg_match('/name="nonce" value="([a-f0-9]+)"/',$body,$firstNonce);preg_match('/name="nonce" value="([a-f0-9]+)"/',$second['body'],$secondNonce);
  smokeCheck($results,'Session persists across requests with fresh form nonce',$second['status']===200&&!empty($firstToken[1])&&($secondToken[1]??null)===$firstToken[1]&&!empty($firstNonce[1])&&!empty($secondNonce[1])&&$firstNonce[1]!==$secondNonce[1]);
 }
 if(str_starts_with($origin,'https://'))smokeCheck($results,$path.' HTTPS transport security',isset($h['strict-transport-security']));
}
foreach(['/assets/css/base.css','/assets/css/marketing.css','/assets/css/booking.css','/assets/css/responsive.css','/assets/css/editorial.css','/assets/js/site.js','/assets/brand-mark.svg'] as $asset){
 $r=smokeGet($origin,assetUrl($asset));$expected=match(pathinfo($asset,PATHINFO_EXTENSION)){'css'=>'text/css','js'=>'javascript','svg'=>'image/svg+xml'};
 smokeCheck($results,$asset.' served and matches release',$r['status']===200&&str_contains($r['headers']['content-type']??'',$expected)&&hash('sha256',$r['body'])===hash_file('sha256',dirname(__DIR__).'/public'.$asset));
}
$robots=smokeGet($origin,'/robots.txt');$map=smokeGet($origin,'/sitemap.xml');
smokeCheck($results,'Robots policy',$robots['status']===200&&($live?str_contains($robots['body'],'Sitemap: '.$canonical.'/sitemap.xml'):str_contains($robots['body'],"Disallow: /\n")));
$expected=count(array_filter(array_keys(routes()),'publicIndexablePath'));
smokeCheck($results,'Sitemap policy',$live?($map['status']===200&&substr_count($map['body'],'<loc>')===$expected&&str_contains($map['body'],$canonical.'/safaris/')):$map['status']===404);
$alias=smokeGet($origin,'/safaris?source=legacy');smokeCheck($results,'Canonical slash redirect',$alias['status']===301&&in_array($alias['headers']['location']??'',['/safaris/?source=legacy',$origin.'/safaris/?source=legacy'],true));
foreach(['/not-a-real-page/','/app/bootstrap.php','/views/pages/home.php','/storage/bookings.sqlite','/.git/config','/.env','/bin/website-preflight.php'] as $path){
 $r=smokeGet($origin,$path);smokeCheck($results,'Protected or missing '.$path,in_array($r['status'],[403,404],true));
}
$failures=array_values(array_filter($results,fn($r)=>!$r['pass']));
echo json_encode(['origin'=>$origin,'mode'=>$argv[2],'checks'=>count($results),'failed'=>count($failures),'results'=>$results,'note'=>'GET-only verification; no requests submitted, no credentials printed, no delivery or visual acceptance claimed.'],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR).PHP_EOL;
exit($failures?1:0);
