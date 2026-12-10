<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/app/views.php';
function check(bool $condition,string $message): void {if(!$condition){fwrite(STDERR,"FAIL: $message\n");exit(1);}echo "PASS: $message\n";}
$v=cleanInput(['mode'=>'safari','experience'=>'overnight-camel-safari','start'=>'2027-01-02','guests'=>'2']);
check(validateEnquiry($v,'2027-01-01')===[],'Valid safari');
check(validateEnquiry(array_replace($v,['mode'=>'stay','end'=>'2027-01-03']),'2027-01-01')===[],'Valid stay');
check(validateEnquiry(array_replace($v,['mode'=>'combined','end'=>'2027-01-03']),'2027-01-01')===[],'Valid combined');
check(validateEnquiry(array_replace($v,['mode'=>'tour']),'2027-01-01')===[],'Valid tour');
foreach([['start'=>'2027-02-30'],['start'=>'2026-12-31'],['guests'=>'1.5'],['guests'=>'31'],['mode'=>'bad'],['experience'=>'bad'],['mode'=>'stay','end'=>'2027-01-02']] as $bad)check(validateEnquiry(array_replace($v,$bad),'2027-01-01')!==[],'Reject '.json_encode($bad));
check(cleanInput(['guests'=>['2']])['guests']==='','Reject array input');
check(str_starts_with(enquiryDraft($v)['href'],'mailto:'.CONTACT_EMAIL.'?'),'Published email handoff');
check(str_contains(enquiryDraft($v)['message'],'Please confirm availability'),'No false confirmation');
check(e('<script>')==='&lt;script&gt;','Escape dynamic input');
