<?php
declare(strict_types=1);
require_once __DIR__.'/catalogue.php';
function cleanInput(array $data): array {
 $defaults=['mode'=>'safari','experience'=>'flexible','start'=>'','end'=>'','guests'=>'2'];
 foreach($defaults as $key=>$default) if(array_key_exists($key,$data)) $defaults[$key]=is_string($data[$key])?substr($data[$key],0,100):'';
 return $defaults;
}
function today(): string {return (new DateTimeImmutable('now',new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');}
function validDate(string $s): bool {
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$s))return false;
 [$y,$m,$d]=array_map('intval',explode('-',$s));
 return checkdate($m,$d,$y);
}
function validateEnquiry(array $v,string $today): array {
 $errors=[];
 if(!in_array($v['mode'],['safari','stay','combined','tour'],true)) $errors[]='Choose a journey type.';
 if(!validDate($v['start'])||$v['start']<$today) $errors[]='Choose an arrival or departure date today or later.';
 if(in_array($v['mode'],['stay','combined'],true)&&(!validDate($v['end'])||$v['end']<=$v['start']))$errors[]='Checkout must be after arrival.';
 if(!ctype_digit($v['guests'])||(int)$v['guests']<1||(int)$v['guests']>30)$errors[]='Enter a guest count from 1 to 30.';
 if(in_array($v['mode'],['safari','combined'],true)&&!in_array($v['experience'],array_merge(['flexible'],array_keys(catalogue())),true))$errors[]='Choose a safari or ask for advice.';
 return $errors;
}
function enquiryDraft(array $v): array {
 $labels=['safari'=>'desert safari','stay'=>'accommodation','combined'=>'stay and safari','tour'=>'cultural or sightseeing tour'];
 $label=$labels[$v['mode']];
 $lines=['Namaste Wanderlust,','','I would like to enquire about '.$label.'.','Arrival / departure: '.$v['start']];
 if(in_array($v['mode'],['stay','combined'],true))$lines[]='Checkout: '.$v['end'];
 $lines[]='Guests: '.$v['guests'];
 if(in_array($v['mode'],['safari','combined'],true))$lines[]='Experience: '.(catalogue()[$v['experience']][1]??'Help me choose');
 $lines=array_merge($lines,['','Please confirm availability, rates and booking terms.','Thank you.']);
 $message=implode("\n",$lines);
 return ['message'=>$message,'href'=>'mailto:'.CONTACT_EMAIL.'?subject='.rawurlencode('Wanderlust '.$label.' enquiry').'&body='.rawurlencode($message)];
}
