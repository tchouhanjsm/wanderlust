<?php
declare(strict_types=1);
function photoMarkup(string $slot,bool $priority=false,string $sizes='(max-width: 650px) 100vw, 50vw'): bool {
    $photo=photoAsset($slot);if(!$photo)return false;
    $srcset=[];foreach($photo['variants'] as $width=>$v)$srcset[]=$v['url'].' '.$width.'w';
    ?><img class="editorial-photo" src="<?= e($photo['src']) ?>" srcset="<?= e(implode(', ',$srcset)) ?>" sizes="<?= e($sizes) ?>" width="<?= $photo['width'] ?>" height="<?= $photo['height'] ?>" alt="<?= e($photo['alt']) ?>" decoding="async" loading="<?= $priority?'eager':'lazy' ?>"<?= $priority?' fetchpriority="high"':'' ?>><?php
    return true;
}
function editorialVisual(string $slot,string $kind,bool $priority=false): void {
    ?><div class="nomad-poster editorial-visual"><?php if(!photoMarkup($slot,$priority)){nomadArtwork($kind);?><span>WANDERLUST / ILLUSTRATION</span><?php } ?></div><?php
}
function photoGallery(array $slots,string $heading): void {
    $slots=array_values(array_filter($slots,fn($s)=>photoAsset($s)!==null));if(!$slots)return;
    ?><section class="wrap section photo-gallery" aria-label="<?= e($heading) ?>"><h2><?= e($heading) ?></h2><div class="photo-grid"><?php foreach($slots as $slot): ?><figure><?php photoMarkup($slot,false,'(max-width: 650px) 100vw, 33vw'); ?></figure><?php endforeach; ?></div></section><?php
}

/** Original landscape illustration, not a photograph of the operator or destination. */
function panoramicHero(): void { ?>
 <div class="panorama-visual">
  <?php if(!photoMarkup('home/hero',true,'100vw')): ?>
  <svg viewBox="0 0 1600 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true" class="panorama-art">
   <rect width="1600" height="800" fill="#e5d9c5"/>
   <circle cx="1195" cy="203" r="105" fill="#f8f0dc"/>
   <path d="M0 407Q310 332 615 407T1220 386T1600 359V800H0Z" fill="#d9c7aa"/>
   <path d="M0 496Q380 329 755 469T1600 400V800H0Z" fill="#c5af8e"/>
   <path d="M0 588Q360 408 792 590T1600 504V800H0Z" fill="#ad9575"/>
   <path d="M0 702Q400 507 870 695T1600 597V800H0Z" fill="#947b59"/>
   <path d="M0 752Q400 557 870 745T1600 647" stroke="#e5d9c5" fill="none" stroke-width="2" opacity=".7"/>
   <path d="M0 774Q400 579 870 767T1600 669" stroke="#e5d9c5" fill="none" stroke-width="2" opacity=".55"/>
  </svg>
  <span class="panorama-caption">Original landscape illustration</span>
  <?php endif; ?>
 </div>
 <?php
}
