<?php
declare(strict_types=1);

/**
 * Owner-approved photographs only. Each key identifies a slot, not a filename.
 * Add an entry after confirming rights and actual subject; see docs/PHOTO_ASSETS.md.
 * An empty registry deliberately uses branded illustration rather than fake photos.
 */
function approvedPhotography(): array { return []; }

/** Clearly labelled design imagery for preview pages. Approved photographs take precedence. */
function previewImage(string $slot): ?array {
    if(indexingEnabled())return null;
    $entry=match($slot){
        'home/hero','safaris/hero'=>[
            'alt'=>'Concept illustration of a camel caravan in the Thar Desert',
            'variants'=>[480=>'concept/thar-480.webp',960=>'concept/thar-960.webp',1140=>'concept/thar-1140.webp'],
        ],
        'home/stay','stay/hero'=>[
            'alt'=>'Concept illustration of sandstone architecture in Jaisalmer’s old city',
            'variants'=>[480=>'concept/jaisalmer-480.webp',960=>'concept/jaisalmer-960.webp',1120=>'concept/jaisalmer-1120.webp'],
        ],
        default=>null,
    };
    return validatePhotoEntry($entry,dirname(__DIR__,2).'/public/assets/images');
}

function photoAsset(string $slot): ?array {
    static $cache=[];
    if(array_key_exists($slot,$cache))return $cache[$slot];
    $entry=approvedPhotography()[$slot]??null;
    return $cache[$slot]=is_array($entry)?validatePhotoEntry($entry,dirname(__DIR__,2).'/public/assets/images'):null;
}
function validatePhotoEntry(?array $entry,string $root): ?array {
    if(!is_array($entry)||empty($entry['alt'])||!is_string($entry['alt'])||trim($entry['alt'])===''||empty($entry['variants'])||!is_array($entry['variants']))return null;
    $variants=[];
    foreach($entry['variants'] as $width=>$filename){
        if(!is_int($width)||$width<160||$width>2400||!is_string($filename)||!preg_match('~^[a-z0-9-]+(?:/[a-z0-9-]+)*/[a-z0-9-]+\.(?:webp|avif|jpe?g)$~D',$filename))return null;
        $path='/assets/images/'.$filename;$full=$root.'/'.$filename;
        $base=realpath($root);$real=realpath($full);
        if(!$base||!$real||!str_starts_with($real,$base.DIRECTORY_SEPARATOR))return null;
        if(!is_file($full)||!is_readable($full)||filesize($full)>600*1024)return null;
        $size=@getimagesize($full);
        $mime=match(pathinfo($filename,PATHINFO_EXTENSION)){'jpg','jpeg'=>'image/jpeg','webp'=>'image/webp','avif'=>'image/avif',default=>''};
        if(!$size||$size[0]!==$width||$size[1]<1||($size['mime']??'')!==$mime)return null;
        $variants[$width]=['url'=>$path,'height'=>$size[1]];
    }
    ksort($variants);$largest=array_key_last($variants);$ratio=$largest/$variants[$largest]['height'];
    foreach($variants as $width=>$v)if(abs($width/$v['height']-$ratio)>.03)return null;
    return ['alt'=>$entry['alt'],'variants'=>$variants,'width'=>$largest,'height'=>$variants[$largest]['height'],'src'=>$variants[$largest]['url']];
}
