<?php
declare(strict_types=1);
function photoMarkup(string $slot,bool $priority=false,string $sizes='(max-width: 650px) 100vw, 50vw'): bool {
    $photo=photoAsset($slot);if(!$photo)return false;
    renderEditorialImage($photo,$priority,$sizes);
    return true;
}
function renderEditorialImage(array $photo,bool $priority,string $sizes): void {
    $srcset=[];foreach($photo['variants'] as $width=>$v)$srcset[]=$v['url'].' '.$width.'w';
    ?><img class="editorial-photo" src="<?= e($photo['src']) ?>" srcset="<?= e(implode(', ',$srcset)) ?>" sizes="<?= e($sizes) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" alt="<?= e($photo['alt']) ?>" decoding="async" loading="<?= $priority?'eager':'lazy' ?>"<?= $priority?' fetchpriority="high"':'' ?>><?php
}
function editorialVisual(string $slot,string $kind,bool $priority=false,string $sizes='(max-width: 650px) 100vw, 50vw'): void {
    ?><div class="nomad-poster editorial-visual"><?php
    if(!photoMarkup($slot,$priority,$sizes)){
        $preview=previewImage($slot);
        if($preview){
            renderEditorialImage($preview,$priority,$sizes);
            ?><span>AI concept image</span><?php
        }else{
            nomadArtwork($kind);
            ?><span>Wanderlust / ILLUSTRATION</span><?php
        }
    }
    ?></div><?php
}
function photoGallery(array $slots,string $heading): void {
    $slots=array_values(array_filter($slots,fn($s)=>photoAsset($s)!==null));if(!$slots)return;
    ?><section class="wrap section photo-gallery" aria-label="<?= e($heading) ?>"><h2><?= e($heading) ?></h2><div class="photo-grid"><?php foreach($slots as $slot): ?><figure><?php photoMarkup($slot,false,'(max-width: 650px) 100vw, 33vw'); ?></figure><?php endforeach; ?></div></section><?php
}
