<?php
declare(strict_types=1);
require_once __DIR__.'/catalogue.php';
function cleanInput(array $data): array {
 $defaults=['mode'=>'safari','experience'=>'flexible','start'=>'','end'=>'','guests'=>'2','safari_date'=>'','stay_position'=>'flexible'];
 foreach($defaults as $key=>$default) if(array_key_exists($key,$data)) $defaults[$key]=is_string($data[$key])?substr($data[$key],0,100):'';
 return $defaults;
}
function today(): string {return (new DateTimeImmutable('now',new DateTimeZone('Asia/Kolkata')))->format('Y-m-d');}
function validDate(string $s): bool {
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/D',$s))return false;
 [$y,$m,$d]=array_map('intval',explode('-',$s));
 return checkdate($m,$d,$y);
}
function stayPositions(): array {return ['flexible'=>'Help me plan','before'=>'Before the safari','after'=>'After the safari','both'=>'Before and after the safari'];}
function safariReturnDate(string $experience,string $date): ?string {
 if(!validDate($date))return null;
 $nights=match($experience){'sunset-camel-safari'=>0,'overnight-camel-safari','full-day-overnight-safari','2-day-camel-safari'=>1,default=>null};
 return $nights===null?null:(new DateTimeImmutable($date))->modify('+'.$nights.' days')->format('Y-m-d');
}
function validateEnquiry(array $v,string $today): array {
 $errors=[];
 if(!in_array($v['mode'],['safari','stay','combined','tour'],true)) $errors[]='Choose a journey type.';
 if(!validDate($v['start'])||$v['start']<$today) $errors[]='Choose an arrival or departure date today or later.';
 if(in_array($v['mode'],['stay','combined'],true)&&(!validDate($v['end'])||$v['end']<=$v['start']))$errors[]='Checkout must be after arrival.';
 if(!ctype_digit($v['guests'])||(int)$v['guests']<1||(int)$v['guests']>30)$errors[]='Enter a guest count from 1 to 30.';
 if(in_array($v['mode'],['safari','combined'],true)&&!in_array($v['experience'],array_merge(['flexible'],array_keys(catalogue())),true))$errors[]='Choose a safari or ask for advice.';
 if($v['mode']==='combined'){
  $safari=$v['safari_date']??'';$position=$v['stay_position']??'flexible';
  if(!isset(stayPositions()[$position]))$errors[]='Choose when you need accommodation.';
  if($safari!==''&&(!validDate($safari)||$safari<$today))$errors[]='Choose a preferred safari departure today or later.';
  if($safari!==''&&validDate($safari)&&validDate($v['start'])&&validDate($v['end'])&&$v['end']>$v['start']){
   $return=safariReturnDate($v['experience'],$safari);
   if($position==='before'&&$v['end']>$safari)$errors[]='For a stay before the safari, checkout must be on or before departure.';
   if($position==='after'&&($return!==null?$v['start']<$return:$v['start']<$safari))$errors[]='For a stay after the safari, arrival must be on or after the safari return.';
   if($position==='both'&&($v['start']>=$safari||$v['end']<=($return??$safari)))$errors[]='For a stay before and after the safari, allow nights on both sides of the journey.';
  }
 }
 return $errors;
}
function enquiryDraft(array $v): array {
 $labels=['safari'=>'desert safari','stay'=>'accommodation','combined'=>'stay and safari','tour'=>'cultural or sightseeing tour'];
 $label=$labels[$v['mode']]??'travel';
 $lines=['Namaste Wanderlust,','','I would like to enquire about '.$label.'.'];
 if(validDate($v['start']??''))$lines[]=(in_array($v['mode'],['stay','combined'],true)?'Accommodation arrival: ':'Departure: ').$v['start'];
 if(in_array($v['mode'],['stay','combined'],true)&&validDate($v['end']??''))$lines[]='Checkout: '.$v['end'];
 if($v['mode']==='combined'){
  if(validDate($v['safari_date']??''))$lines[]='Preferred safari departure: '.$v['safari_date'];
  $lines[]='Accommodation: '.(stayPositions()[$v['stay_position']??'flexible']??'Help me plan');
 }
 if(ctype_digit($v['guests']??'')&&(int)$v['guests']>=1&&(int)$v['guests']<=30)$lines[]='Guests: '.$v['guests'];
 if(in_array($v['mode'],['safari','combined'],true))$lines[]='Experience: '.(catalogue()[$v['experience']][1]??'Help me choose');
 $lines=array_merge($lines,['','Please confirm availability, rates and booking terms.','Thank you.']);
 $message=implode("\n",$lines);
 return ['message'=>$message,'href'=>'mailto:'.CONTACT_EMAIL.'?subject='.rawurlencode('Wanderlust '.$label.' enquiry').'&body='.rawurlencode($message)];
}
