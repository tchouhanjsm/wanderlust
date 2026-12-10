<?php
declare(strict_types=1);

/** Preferences describe planning intent, never verified physical suitability or availability. */
function finderChoices(): array {
 return [
  'time'=>['any'=>'Flexible','afternoon'=>'One afternoon','night'=>'Afternoon + one night','full-day'=>'Full day + one night','two-days'=>'Two days'],
  'preference'=>['any'=>'Open to ideas','sunset'=>'Sunset and return','stars'=>'Sleep outdoors','longer'=>'More time riding'],
  'group'=>['any'=>'Not specified','solo'=>'Solo traveller','couple'=>'Couple','family'=>'Family','friends'=>'Friends / group'],
  'privacy'=>['any'=>'No preference','private'=>'Private journey','shared'=>'Ask about shared arrangements']
 ];
}
function safariPreferences(array $query): array {
 $out=[];foreach(finderChoices() as $key=>$options){
  $value=$query[$key]??'any';$out[$key]=is_string($value)&&isset($options[$value])?$value:'any';
 }
 return $out;
}
function safariRecommendation(array $input): array {
 $p=safariPreferences($input);
 if($p['privacy']==='private')return ['matches'=>['private-desert-safari'],'consult'=>true,'reason'=>'Discuss the requested duration, route and overnight preferences for your group.'];
 $standard=[
  'sunset-camel-safari'=>['afternoon','sunset'],
  'overnight-camel-safari'=>['night','stars'],
  'full-day-overnight-safari'=>['full-day','stars','longer'],
  '2-day-camel-safari'=>['two-days','stars','longer']
 ];
 $matches=[];
 foreach($standard as $slug=>$tags){
  if($p['time']!=='any'&&$tags[0]!==$p['time'])continue;
  if($p['preference']!=='any'&&!in_array($p['preference'],$tags,true))continue;
  $matches[]=$slug;
 }
 if(!$matches)return ['matches'=>[],'consult'=>true,'reason'=>'No published itinerary matches both choices. Change your preferences or discuss a tailored route.'];
 return ['matches'=>$matches,'consult'=>$p['group']==='family'||$p['privacy']==='shared','reason'=>'These published itineraries match your time and experience preferences. Confirm riding comfort, group arrangements and availability directly.'];
}
function recommendationNote(array $input): string {
 $p=safariPreferences($input);$choices=finderChoices();$parts=[];
 foreach($p as $key=>$value)if($value!=='any')$parts[]=ucfirst($key).': '.$choices[$key][$value];
 return $parts?'Safari preferences: '.implode('; ',$parts).'.':'';
}
function tripContext(array $input): array {
 $out=[];
 foreach(['start','end'] as $key)if(is_string($input[$key]??null)&&validDate($input[$key])&&$input[$key]>=today())$out[$key]=$input[$key];
 if(isset($out['end'])&&(!isset($out['start'])||$out['end']<=$out['start']))unset($out['end']);
 if(is_string($input['guests']??null)&&ctype_digit($input['guests'])&&(int)$input['guests']>=1&&(int)$input['guests']<=30)$out['guests']=(string)(int)$input['guests'];
 return $out;
}
function recommendationDetail(string $slug,array $input): string {
 if(!isset(catalogue()[$slug]))throw new InvalidArgumentException('Unknown safari');
 $query=tripContext($input)+safariPreferences($input);
 return '/safaris/'.$slug.'/?'.http_build_query($query,'','&',PHP_QUERY_RFC3986);
}
function recommendationEnquiry(string $slug,array $input,string $mode='safari'): string {
 if(!isset(catalogue()[$slug]))throw new InvalidArgumentException('Unknown safari');
 $query=['mode'=>$mode==='combined'?'combined':'safari','experience'=>$slug]+tripContext($input);
 // A finder date is a safari departure, never an assumed hotel arrival.
 if($mode==='combined'&&isset($query['start'])){$query['safari_date']=$query['start'];unset($query['start'],$query['end']);}
 $note=recommendationNote($input);
 if($note!=='')$query['notes']=$note;
 return '/enquiry/?'.http_build_query($query,'','&',PHP_QUERY_RFC3986);
}
