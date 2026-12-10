<?php
declare(strict_types=1);
// A disposable release only. No fixture is added to public content or deployed.
$tmp=sys_get_temp_dir().'/wl-release-qa-'.bin2hex(random_bytes(5));mkdir($tmp,0700);
$release=$tmp.'/release';mkdir($release,0700);mkdir($tmp.'/data',0700);
$root=dirname(__DIR__);
foreach(['app','views','public','bin'] as $dir){
 mkdir($release.'/'.$dir,0700);
 $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::SELF_FIRST);
 foreach($it as $f){
  $target=$release.'/'.substr($f->getPathname(),strlen($root)+1);
  if($f->isDir())mkdir($target,0700);else copy($f->getPathname(),$target);
 }
}
$room=['approved'=>true,'name'=>'Private QA room','description'=>'Private fixture','beds'=>'Fixture','bathroom'=>'Fixture','check_in'=>'Fixture','check_out'=>'Fixture','policies'=>'Fixture','occupancy'=>2,'amenities'=>[]];
$roomsFile=$release.'/app/Content/rooms.php';
$roomsSource=file_get_contents($roomsFile);
file_put_contents($roomsFile,str_replace('function roomEntries()','function originalRoomEntries()',$roomsSource)."\nfunction roomEntries(): array {return ".var_export(['private-qa'=>$room],true).";}\n");
$img=$release.'/public/assets/images/test';
if(!is_dir($img))mkdir($img,0700,true);
$fixture=file_get_contents(__DIR__.'/website.php');
preg_match("~base64_decode\\('([A-Za-z0-9+/=]+)',true\\)~",$fixture,$match);
file_put_contents($img.'/fixture.jpg',base64_decode($match[1],true));
$slots=['home/hero','home/stay','stay/hero','brand/social','rooms/private-qa/hero'];
foreach(array_keys(catalogue()) as $slug)$slots[]='safaris/'.$slug.'/hero';
$registry=[];foreach($slots as $slot)$registry[$slot]=['alt'=>'Private synthetic fixture','variants'=>[160=>'test/fixture.jpg']];
$file=$release.'/app/Content/photography.php';
file_put_contents($file,str_replace('function approvedPhotography()','function originalApprovedPhotography()',file_get_contents($file))."\nfunction approvedPhotography(): array {return ".var_export($registry,true).";}\n");
$origin='https://wanderlust.example';$approvalFile=$tmp.'/approval.json';
$record=['origin'=>$origin,'release_fingerprint'=>launchFingerprint($release),'approvals'=>[]];
foreach(launchApprovalRequirements() as $id=>$label)$record['approvals'][$id]=['approved'=>true,'approved_by'=>'QA only','approved_at'=>gmdate('Y-m-d\TH:i:s+00:00',time()-60),'evidence'=>'Synthetic isolated fixture, not real approval'];
file_put_contents($approvalFile,json_encode($record));chmod($approvalFile,0600);
$env=['WANDERLUST_CANONICAL_ORIGIN'=>$origin,'WANDERLUST_ENABLE_INDEXING'=>'0','WANDERLUST_DATA_DIR'=>$tmp.'/data','WANDERLUST_MAIL_FROM'=>'qa@example.invalid','WANDERLUST_MAIL_TO'=>'qa@example.invalid','WANDERLUST_LAUNCH_APPROVALS'=>$approvalFile];
$run=function(array $extra=[])use($env,$release): array{
 $cmd='';foreach(array_replace($env,$extra) as $k=>$v)$cmd.=$k.'='.escapeshellarg($v).' ';
 $cmd.=escapeshellarg(PHP_BINARY).' '.escapeshellarg($release.'/bin/website-preflight.php').' --production';
 exec($cmd,$lines,$status);return [$status,json_decode(implode("\n",$lines),true,512,JSON_THROW_ON_ERROR)];
};
try{
 [$status,$report]=$run();check($status===0&&$report['ready']===true&&$report['blocked']===0&&$report['manual_reviews']===0,'Full production preflight accepts legitimate private fixture approvals and complete fixture configuration');
 [$status,$report]=$run(['WANDERLUST_LAUNCH_APPROVALS'=>'']);check($status!==0&&!$report['ready'],'Full production preflight rejects absent approval');
 file_put_contents($release.'/public/assets/css/base.css',"\n/* changed test release */",FILE_APPEND);
 [$status,$report]=$run();check($status!==0&&!$report['ready'],'Full production preflight rejects stale release approval');
}finally{
 $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($tmp,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);
 foreach($it as $f){if($f->isDir())rmdir($f->getPathname());else unlink($f->getPathname());}rmdir($tmp);
}
