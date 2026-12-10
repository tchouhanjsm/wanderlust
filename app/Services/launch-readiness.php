<?php
declare(strict_types=1);
/** A private operator attestation, not a signature or proof of third-party delivery. */
function launchApprovalRequirements(): array {
 return [
  'room_information'=>'Approved actual accommodation facts and images.',
  'policy_approval'=>'Approved payment, cancellation, refund, privacy and retention terms.',
  'legacy_urls'=>'Reviewed old URL export and relevant redirect verification.',
  'hosting_and_delivery'=>'Verified actual HTTPS host, document root, sessions, storage, backup and controlled staff receipt.',
  'visual_and_accessibility_acceptance'=>'Reviewed real-device layout, photographs, content and accessibility.',
  'launch_authorization'=>'Owner authorization to publish this exact release on this domain.'
 ];
}
function launchFingerprint(string $root): string {
 $files=[];
 foreach(['app','views','public','bin'] as $dir){
  $it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$dir,FilesystemIterator::SKIP_DOTS));
  foreach($it as $f){
   if($f->isLink()||!$f->isFile())throw new RuntimeException('Unsafe release entry');
   $path=substr($f->getPathname(),strlen($root)+1);$hash=hash_file('sha256',$f->getPathname());
   if($hash===false)throw new RuntimeException('Unreadable release entry');
   $files[$path]=$hash;
  }
 }
 ksort($files,SORT_STRING);return hash('sha256',json_encode($files,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES));
}
function readLaunchApprovals(string $path,string $root): array {
 if($path==='')return [];
 clearstatcache(true,$path);$real=realpath($path);$release=realpath($root);
 if(!$real||!$release||is_link($path)||!is_file($real)||str_starts_with($real,$release.DIRECTORY_SEPARATOR)||($mode=fileperms($real))===false||($mode&0077)!==0||filesize($real)>65536)throw new RuntimeException('Approval file must be private, regular and outside the release.');
 $parent=dirname($real);
 if((fileperms($parent)&0077)!==0)throw new RuntimeException('Approval directory must be private.');
 $data=json_decode((string)file_get_contents($real),true,32,JSON_THROW_ON_ERROR);
 if(!is_array($data))throw new RuntimeException('Invalid approval record');
 return $data;
}
function launchApprovalStates(array $record,string $fingerprint,?string $origin,int $now): array {
 $bound=$origin!==null&&($record['origin']??null)===$origin&&($record['release_fingerprint']??null)===$fingerprint;
 $result=[];
 foreach(launchApprovalRequirements() as $id=>$description){
  $entry=$record['approvals'][$id]??null;
  $date=is_array($entry)&&is_string($entry['approved_at']??null)?$entry['approved_at']:'';
  $at=preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}[+-]\d{2}:\d{2}$/D',$date)?DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:sP',$date):false;
  $validDate=$at&&$at->format('Y-m-d\TH:i:sP')===$date&&$at->getTimestamp()<=$now;
  $valid=$bound&&is_array($entry)&&($entry['approved']??null)===true&&$validDate
   &&is_string($entry['approved_by']??null)&&trim($entry['approved_by'])!==''&&strlen($entry['approved_by'])<=120
   &&is_string($entry['evidence']??null)&&trim($entry['evidence'])!==''&&strlen($entry['evidence'])<=2000;
  $result[$id]=$valid?'pass':'review';
 }
 return $result;
}
function launchReady(array $checks,bool $production): bool {
 foreach($checks as $check)if($check['state']==='fail'||($production&&$check['state']!=='pass'))return false;
 return true;
}
