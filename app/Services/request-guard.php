<?php
declare(strict_types=1);
function requestTokens(array $tokens,int $now): array {
 return array_slice(array_filter($tokens,fn($t)=>is_int($t)&&$t>$now-7200),-20,20,true);
}
function issueRequestToken(array &$tokens,int $now): string {
 $tokens=requestTokens($tokens,$now);$nonce=bin2hex(random_bytes(16));$tokens[$nonce]=$now;
 $tokens=array_slice($tokens,-20,20,true);return $nonce;
}
function requestTokenValid(array $tokens,string $nonce,int $now): bool {
 return isset($tokens[$nonce])&&is_int($tokens[$nonce])&&$tokens[$nonce]>$now-7200;
}
function publicRequestAllowed(PDO $db,string $source,int $now): bool {
 $db->exec('CREATE TABLE IF NOT EXISTS public_request_limits (bucket TEXT PRIMARY KEY, attempts INTEGER NOT NULL, expires INTEGER NOT NULL)');
 $keys=['source:'.hash('sha256',$source),'global'];$limits=[12,120];
 $db->exec('BEGIN IMMEDIATE');
 try{
  $s=$db->prepare('DELETE FROM public_request_limits WHERE expires<=?');$s->execute([$now]);
  foreach($keys as $i=>$key){$s=$db->prepare('SELECT attempts FROM public_request_limits WHERE bucket=?');$s->execute([$key]);if((int)$s->fetchColumn()>=$limits[$i]){$db->exec('ROLLBACK');return false;}}
  foreach($keys as $key){$s=$db->prepare('INSERT INTO public_request_limits(bucket,attempts,expires) VALUES(?,1,?) ON CONFLICT(bucket) DO UPDATE SET attempts=attempts+1');$s->execute([$key,$now+600]);}
  $db->exec('COMMIT');return true;
 }catch(Throwable $e){$db->exec('ROLLBACK');throw $e;}
}
