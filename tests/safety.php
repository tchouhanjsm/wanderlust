<?php
declare(strict_types=1);
$dir=sys_get_temp_dir().'/wanderlust-safety-'.bin2hex(random_bytes(5));putenv('WANDERLUST_DATA_DIR='.$dir);
$db=operationsDb();$start=(new DateTimeImmutable(today()))->modify('+2 days')->format('Y-m-d');
$v=bookingFields(['mode'=>'safari','start'=>$start,'guests'=>'2','name'=>'Safety QA','email'=>'safety@example.invalid','nonce'=>str_repeat('d',32)]);
$r=bookingRecord($db,$v);
check(!bookingRecord($db,$v)['new'],'Exact retry returns original booking');
try{bookingRecord($db,array_replace($v,['name'=>'Changed']));check(false,'Changed replay rejected');}catch(DomainException){check(true,'Changed replay rejected');}
check((int)$db->query('SELECT COUNT(*) FROM bookings')->fetchColumn()===1,'Replay creates no extra record');
check(bookingErrors(array_replace($v,['name'=>str_repeat('a',121)]),today())!==[],'Reject overlong name');
check(bookingErrors(array_replace($v,['notes'=>"bad".chr(255)]),today())!==[],'Reject malformed UTF-8');
$tokens=[];$nonce=issueRequestToken($tokens,10000);
check(requestTokenValid($tokens,$nonce,10001)&&!requestTokenValid([],$nonce,10001),'Form token bound to issuing session');
check(!requestTokenValid($tokens,$nonce,17200),'Form token expires after two hours');
for($i=0;$i<25;$i++)issueRequestToken($tokens,10002+$i);
check(count($tokens)===20&&!requestTokenValid($tokens,$nonce,10030),'Bounded token storage');
for($i=0;$i<12;$i++)check(publicRequestAllowed($db,'source-a',10000),'Public request rate limit '.($i+1));
check(!publicRequestAllowed($db,'source-a',10001)&&publicRequestAllowed($db,'source-b',10001),'Persistent per-source request limit');
check(publicRequestAllowed($db,'source-a',10601),'Rate limit expires');
check(reservationUpdate($db,$r['reference'],0,'confirmed','Verified',true),'Prepare confirmed booking for backup');
$snapshot=backupCreate();check($snapshot['counts']['bookings']===1&&$snapshot['counts']['reservation_state']===1&&$snapshot['counts']['reservation_events']===1,'Consistent backup includes operational history');
check(backupVerify($snapshot['file'])===$snapshot['counts'],'Read-only backup integrity verification');
clearstatcache(true,$snapshot['file']);check((fileperms($snapshot['file'])&0777)===0600,'Backup is private');
check(reservationUpdate($db,$r['reference'],1,'cancelled','Later change',false),'Change live booking after backup');
$restored=new PDO('sqlite:'.$snapshot['file'],null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::SQLITE_ATTR_OPEN_FLAGS=>PDO::SQLITE_OPEN_READONLY]);
check(reservationGet($restored,$r['reference'])['status']==='confirmed'&&reservationGet($db,$r['reference'])['status']==='cancelled','Snapshot recoverable independently of live changes');$restored=null;
$bad=$dir.'/backups/corrupt.sqlite';file_put_contents($bad,'not a database');
try{backupVerify($bad);check(false,'Reject corrupt backup');}catch(Throwable){check(true,'Reject corrupt backup');}
unlink($bad);unlink($snapshot['file']);rmdir($dir.'/backups');$db=null;
chmod($dir,0755);try{bookingDb();check(false,'Reject public-readable storage');}catch(RuntimeException){check(true,'Reject public-readable storage');}chmod($dir,0700);
unlink($dir.'/bookings.sqlite');rmdir($dir);putenv('WANDERLUST_DATA_DIR');
