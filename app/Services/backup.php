<?php
declare(strict_types=1);
/** Snapshot only, never restore over an active database automatically. */
function backupVerify(string $file): array {
 if(!is_file($file)||is_link($file)||filesize($file)===0)throw new RuntimeException('Invalid backup file');
 $db=new PDO('sqlite:'.$file,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::SQLITE_ATTR_OPEN_FLAGS=>PDO::SQLITE_OPEN_READONLY]);
 if($db->query('PRAGMA integrity_check')->fetchColumn()!=='ok'||$db->query('PRAGMA foreign_key_check')->fetch(PDO::FETCH_ASSOC)!==false)throw new RuntimeException('Database integrity check failed');
 $tables=$db->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
 if(!in_array('bookings',$tables,true))throw new RuntimeException('Backup does not contain bookings');
 $counts=[];foreach(['bookings','reservation_state','reservation_events'] as $table)if(in_array($table,$tables,true))$counts[$table]=(int)$db->query('SELECT COUNT(*) FROM '.$table)->fetchColumn();
 return $counts;
}
function backupCreate(): array {
 $dir=bookingStorageDir();$source=$dir.'/bookings.sqlite';
 if(!is_file($source)||is_link($source))throw new RuntimeException('Source database not found');
 $backupDir=$dir.'/backups';
 if(is_link($backupDir)||(!is_dir($backupDir)&&!mkdir($backupDir,0700)))throw new RuntimeException('Unsafe backup directory');
 if((fileperms($backupDir)&0077)!==0)throw new RuntimeException('Backup directory must be private');
 $name='wanderlust-'.gmdate('Ymd-His').'-'.bin2hex(random_bytes(6)).'.sqlite';$file=$backupDir.'/'.$name;$tmp=$file.'.partial';
 $mask=umask(0077);
 try{
  $db=bookingDb();$db->exec('VACUUM INTO '.$db->quote($tmp));$db=null;
  if(!chmod($tmp,0600))throw new RuntimeException('Unable to secure snapshot');
  $counts=backupVerify($tmp);
  if(!rename($tmp,$file))throw new RuntimeException('Unable to publish snapshot');
  return ['file'=>$file,'counts'=>$counts,'sha256'=>hash_file('sha256',$file)];
 }finally{if(is_file($tmp))unlink($tmp);umask($mask);}
}
