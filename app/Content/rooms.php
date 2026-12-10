<?php
declare(strict_types=1);

/** Only owner-approved, complete categories are registered here. No demo inventory. */
function roomEntries(): array {return [];}
function validateRoom(string $slug,array $entry): ?array {
 if(!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$slug)||($entry['approved']??false)!==true)return null;
 foreach(['name','description','beds','bathroom','check_in','check_out','policies'] as $field)
  if(!is_string($entry[$field]??null)||trim($entry[$field])===''||!preg_match('//u',$entry[$field])||strlen($entry[$field])>2000)return null;
 if(strlen($entry['name'])>120)return null;
 if(!is_int($entry['occupancy']??null)||$entry['occupancy']<1||$entry['occupancy']>30)return null;
 if(!is_array($entry['amenities']??null))return null;
 foreach($entry['amenities'] as $amenity)if(!is_string($amenity)||trim($amenity)===''||!preg_match('//u',$amenity)||strlen($amenity)>120)return null;
 foreach(['size','seasonal_pricing'] as $optional)if(isset($entry[$optional])&&(!is_string($entry[$optional])||trim($entry[$optional])===''||!preg_match('//u',$entry[$optional])||strlen($entry[$optional])>1000))return null;
 return $entry;
}
function approvedRooms(): array {
 $out=[];foreach(roomEntries() as $slug=>$entry)if(is_string($slug)&&is_array($entry)&&($room=validateRoom($slug,$entry))!==null)$out[$slug]=$room;
 return $out;
}
function roomEnquiry(string $slug,bool $combined=false): string {
 $room=approvedRooms()[$slug]??null;
 $query=['mode'=>$combined?'combined':'stay','experience'=>'flexible'];
 if($room)$query['notes']='Room preference: '.$room['name'];
 return '/enquiry/?'.http_build_query($query,'','&',PHP_QUERY_RFC3986);
}
