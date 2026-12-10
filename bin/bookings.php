<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/app/bootstrap.php';
$db=bookingDb();
if(isset($argv[1])){
 $s=$db->prepare('SELECT reference,created_at,details,email_state,whatsapp_state FROM bookings WHERE reference=?');$s->execute([$argv[1]]);
 $row=$s->fetch(PDO::FETCH_ASSOC);if(!$row){fwrite(STDERR,"Not found\n");exit(1);} $row['details']=json_decode($row['details'],true);echo json_encode($row,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE).PHP_EOL;
}else foreach($db->query('SELECT reference,created_at,email_state,whatsapp_state FROM bookings ORDER BY created_at DESC LIMIT 100',PDO::FETCH_ASSOC) as $row)echo implode("\t",$row).PHP_EOL;
