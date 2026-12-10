<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/app/bootstrap.php';
try{
 if(($argv[1]??'')==='verify'&&isset($argv[2])){
  $file=$argv[2];echo json_encode(['integrity'=>'ok','counts'=>backupVerify($file),'sha256'=>hash_file('sha256',$file)],JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR).PHP_EOL;
 }elseif(count($argv)===1){echo json_encode(backupCreate(),JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR).PHP_EOL;}
 else{fwrite(STDERR,"Usage: php bin/backup.php [verify FILE]\n");exit(2);}
}catch(Throwable){fwrite(STDERR,"Backup operation failed. Check private storage, permissions and database integrity.\n");exit(1);}
