<?php
declare(strict_types=1);

/**
 * Owner-approved photographs only. Each key identifies a slot, not a filename.
 * Add an entry after confirming rights and actual subject; see docs/PHOTO_ASSETS.md.
 * An empty registry deliberately uses branded illustration rather than fake photos.
 */
function approvedPhotography(): array { return []; }

function photoAsset(string $slot): ?array {
    $entry=approvedPhotography()[$slot]??null;
    if(!is_array($entry)||empty($entry['alt'])||!is_string($entry['alt'])||empty($entry['variants'])||!is_array($entry['variants']))return null;
    $variants=[];
    foreach($entry['variants'] as $width=>$filename){
        if(!is_int($width)||$width<160||$width>2400||!is_string($filename)||!preg_match('~^[a-z0-9-]+(?:/[a-z0-9-]+)*/[a-z0-9-]+\.(?:webp|avif|jpe?g)$~D',$filename))return null;
        $path='/assets/images/'.$filename;$full=dirname(__DIR__,2).'/public'.$path;
        if(!is_file($full)||!is_readable($full))return null;
        $size=@getimagesize($full);
        if(!$size||$size[0]!==$width||$size[1]<1)return null;
        $variants[$width]=['url'=>$path,'height'=>$size[1]];
    }
    ksort($variants);$largest=array_key_last($variants);$ratio=$largest/$variants[$largest]['height'];
    foreach($variants as $width=>$v)if(abs($width/$v['height']-$ratio)>.03)return null;
    return ['alt'=>$entry['alt'],'variants'=>$variants,'width'=>$largest,'height'=>$variants[$largest]['height'],'src'=>$variants[$largest]['url']];
}
