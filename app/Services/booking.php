<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/Domain/enquiry.php';
function bookingStorageDir(): string {
 $dir=getenv('WANDERLUST_DATA_DIR')?:dirname(__DIR__,2).'/storage';
 if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Storage unavailable');
 $real=realpath($dir);$public=realpath(dirname(__DIR__,2).'/public');
 if(!$real||!$public||is_link($dir)||$real===$public||str_starts_with($real,$public.DIRECTORY_SEPARATOR))throw new RuntimeException('Unsafe storage directory');
 clearstatcache(true,$real);
 if((fileperms($real)&0077)!==0)throw new RuntimeException('Storage must be private (0700)');
 return $real;
}
function bookingDb(): PDO {
 $dir=bookingStorageDir();$file=$dir.'/bookings.sqlite';
 foreach(['','-journal','-wal','-shm'] as $suffix)if(is_link($file.$suffix)||(file_exists($file.$suffix)&&!is_file($file.$suffix)))throw new RuntimeException('Unsafe database path');
 $mask=umask(0077);
 try{
  $db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  if(!chmod($file,0600))throw new RuntimeException('Cannot secure database');
  $db->exec('PRAGMA busy_timeout=5000');$db->exec('PRAGMA foreign_keys=ON');
  $db->exec("CREATE TABLE IF NOT EXISTS bookings (reference TEXT PRIMARY KEY, nonce TEXT UNIQUE NOT NULL, created_at TEXT NOT NULL, details TEXT NOT NULL, email_state TEXT NOT NULL DEFAULT 'pending', whatsapp_state TEXT NOT NULL DEFAULT 'pending')");
  return $db;
 }finally{umask($mask);}
}
function bookingFields(array $data): array {
 $v=cleanInput($data);
 foreach(['name'=>120,'email'=>254,'phone'=>40,'notes'=>1000,'nonce'=>64,'csrf'=>64,'website'=>100] as $key=>$max)$v[$key]=isset($data[$key])&&is_string($data[$key])?trim(substr($data[$key],0,$max+1)):'';
 return $v;
}
function bookingErrors(array $v,string $day): array {
 $errors=validateEnquiry($v,$day);
 foreach(['name'=>120,'email'=>254,'phone'=>40,'notes'=>1000] as $key=>$max)if(strlen($v[$key])>$max||!preg_match('//u',$v[$key]))$errors[]='Check the length and characters in '.$key.'.';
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
 // Optional combined fields are appended only when meaningful; legacy records and exact replay stay byte-compatible.
 if($v['mode']==='combined'){
  if(($v['safari_date']??'')!=='')$details['safari_date']=$v['safari_date'];
  if(($v['stay_position']??'flexible')!=='flexible')$details['stay_position']=$v['stay_position'];
 }
 $ref='WL-'.strtoupper(bin2hex(random_bytes(8)));
 $s=$db->prepare('INSERT OR IGNORE INTO bookings(reference,nonce,created_at,details) VALUES(?,?,?,?)');$s->execute([$ref,$v['nonce'],gmdate('c'),json_encode($details,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE)]);
 if($s->rowCount()===1)return ['reference'=>$ref,'details'=>$details,'new'=>true];
 $s=$db->prepare('SELECT reference,details FROM bookings WHERE nonce=?');$s->execute([$v['nonce']]);$row=$s->fetch(PDO::FETCH_ASSOC);
 if(!$row)throw new RuntimeException('Unable to persist request');
 $stored=json_decode($row['details'],true,512,JSON_THROW_ON_ERROR);
 if($stored!==$details)throw new DomainException('Request already used with different details');
 return ['reference'=>$row['reference'],'details'=>$stored,'new'=>false];
}
