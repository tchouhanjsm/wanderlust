<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/Services/launch-readiness.php';
$baseDay=today();$first=(new DateTimeImmutable($baseDay))->modify('+12 days')->format('Y-m-d');$departure=(new DateTimeImmutable($first))->modify('+1 day')->format('Y-m-d');$return=(new DateTimeImmutable($departure))->modify('+1 day')->format('Y-m-d');$checkout=(new DateTimeImmutable($return))->modify('+1 day')->format('Y-m-d');
$v=bookingFields(['mode'=>'combined','experience'=>'overnight-camel-safari','start'=>$first,'end'=>$checkout,'safari_date'=>$departure,'stay_position'=>'both','guests'=>'2','name'=>'Stabilization QA','email'=>'qa@example.invalid','nonce'=>str_repeat('e',32)]);
check(bookingErrors($v,$baseDay)===[],'Combined journey supports both sides of overnight safari');
foreach([['end'=>$return],['start'=>$departure],['safari_date'=>'2026-02-30'],['stay_position'=>'invalid'],['stay_position'=>'before'],['stay_position'=>'after']] as $invalid)check(bookingErrors(array_replace($v,$invalid),$baseDay)!==[],'Reject conflicting combined dates: '.json_encode($invalid));
check(bookingErrors(array_replace($v,['stay_position'=>'before','end'=>$departure]),$baseDay)===[],'Before safari checkout on departure');
check(bookingErrors(array_replace($v,['stay_position'=>'after','start'=>$return]),$baseDay)===[],'After safari arrival on return');
check(bookingErrors(array_replace($v,['stay_position'=>'flexible','safari_date'=>'']),$baseDay)===[],'Flexible unknown safari date');
check(str_contains(enquiryDraft($v)['message'],$departure)&&str_contains(enquiryDraft($v)['message'],'Before and after the safari')&&!str_contains(enquiryDraft($v)['message'],'qa@example.invalid'),'Planning handoff includes date and placement, not guest contact');
$dir=sys_get_temp_dir().'/wl-stabilize-'.bin2hex(random_bytes(5));mkdir($dir,0700);putenv('WANDERLUST_DATA_DIR='.$dir);
$db=operationsDb();
$legacy=array_diff_key($v,array_flip(['safari_date','stay_position']));$legacy['nonce']=str_repeat('f',32);$old=bookingRecord($db,$legacy);
check(!bookingRecord($db,bookingFields($legacy))['new'],'Legacy combined record replay remains identical');
$r=bookingRecord($db,$v);check(!bookingRecord($db,$v)['new'],'Combined request exact replay remains idempotent');
try{bookingRecord($db,array_replace($v,['safari_date'=>$return]));check(false,'Changed safari date rejected on replay');}catch(DomainException){check(true,'Changed safari date rejected on replay');}
$t=hrtime(true);notifyBooking($db,$r,fn()=>throw new RuntimeException('test provider unavailable'),fn()=>'failed');
$ms=(int)((hrtime(true)-$t)/1000000);$saved=reservationGet($db,$r['reference']);
check($saved['details']['safari_date']===$departure&&$saved['details']['stay_position']==='both'&&$saved['email_state']==='unknown'&&$saved['whatsapp_state']==='failed','Provider failure preserves request and staff-visible details');
echo "Controlled notification failure processing: ".$ms." ms (in-process stubs, not production).\n";
check(str_contains(notificationMessage($r),'Preferred safari departure: '.$departure),'Staff email contains preferred safari date');
$db=null;unlink($dir.'/bookings.sqlite');rmdir($dir);putenv('WANDERLUST_DATA_DIR');
$hash=str_repeat('a',64);$origin='https://wanderlust.example';$now=time();
$approval=['origin'=>$origin,'release_fingerprint'=>$hash,'approvals'=>[]];
foreach(launchApprovalRequirements() as $id=>$label)$approval['approvals'][$id]=['approved'=>true,'approved_by'=>'QA fixture only','approved_at'=>gmdate('Y-m-d\TH:i:s+00:00',$now-10),'evidence'=>'Synthetic test assertion'];
$states=launchApprovalStates($approval,$hash,$origin,$now);
$checks=array_map(fn($state)=>['state'=>$state],array_values($states));$checks[]=['state'=>'pass'];
check(launchReady($checks,true),'Completed valid manual approvals can satisfy production gate');
check(!launchReady([['state'=>'blocked']],true)&&launchReady([['state'=>'blocked']],false)&&!launchReady([['state'=>'fail']],false),'Preview and production distinguish real engineering failure from content blocker');
check(!in_array('pass',launchApprovalStates($approval,str_repeat('b',64),$origin,$now),true),'Changed release invalidates approval');
check(!in_array('pass',launchApprovalStates($approval,$hash,'https://other.example',$now),true),'Changed origin invalidates approval');
$approval['approvals']['launch_authorization']['approved']=false;check(launchApprovalStates($approval,$hash,$origin,$now)['launch_authorization']==='review','Explicit launch authorization required');
$approval['approvals']['policy_approval']['approved_at']='2099-01-01T00:00:00+00:00';check(launchApprovalStates($approval,$hash,$origin,$now)['policy_approval']==='review','Future attestation rejected');
$tmp=sys_get_temp_dir().'/wl-approval-'.bin2hex(random_bytes(5));mkdir($tmp,0700);$file=$tmp.'/approval.json';file_put_contents($file,json_encode($approval));chmod($file,0600);
check(readLaunchApprovals($file,dirname(__DIR__))===$approval,'Private approval file readable');
chmod($file,0644);try{readLaunchApprovals($file,dirname(__DIR__));check(false,'Unsafe approval file rejected');}catch(RuntimeException){check(true,'Unsafe approval file rejected');}
unlink($file);rmdir($tmp);
