<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
$photos=[];foreach(photographySlots() as $slot=>$purpose){
 $asset=photoAsset($slot);$photos[]=['slot'=>$slot,'purpose'=>$purpose,'status'=>$asset?'ready':(array_key_exists($slot,approvedPhotography())?'invalid':'missing'),'widths'=>$asset?array_keys($asset['variants']):[]];
}
$rooms=[];foreach(roomEntries() as $slug=>$entry)$rooms[]=['slug'=>$slug,'status'=>isset(approvedRooms()[$slug])?'ready':(is_array($entry)&&($entry['approved']??false)===true?'invalid':'draft')];
echo json_encode(['photo_slots'=>$photos,'room_categories'=>$rooms,'room_fields'=>['required'=>['name','description','occupancy','beds','bathroom','amenities','check_in','check_out','policies'],'optional'=>['size','seasonal_pricing'],'approval'=>'Explicit approved=true only after operator verification'],'unrecognized_photo_slots'=>array_values(array_diff(array_keys(approvedPhotography()),array_keys(photographySlots()))),'note'=>'Read-only content inventory; no placeholder rooms or images published.'],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR).PHP_EOL;
