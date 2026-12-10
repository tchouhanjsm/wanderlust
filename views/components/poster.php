<?php
declare(strict_types=1);
/** Original, abstract landscape graphics for development. Not property photography. */
function nomadArtwork(string $kind='desert'): void {
 $palette=match($kind){
  'night'=>['#514b43','#e5d9c5','#c5b392','#9d8d76','#796b59','#62594e'],
  'city'=>['#e5d9c5','#f8f0dc','#d9c7aa','#c5af8e','#ad9575','#947b59'],
  default=>['#e5d9c5','#f8f0dc','#d9c7aa','#c5af8e','#ad9575','#947b59']
 };
 ?>
 <svg class="poster-art" viewBox="0 0 1000 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
  <rect width="1000" height="600" fill="<?= $palette[0] ?>"/>
  <circle cx="685" cy="163" r="79" fill="<?= $palette[1] ?>"/>
  <?php if($kind==='city'): ?>
  <path d="M0 355H95V300H140V330H220V238H286V263H345V195H421V240H485V310H550V255H623V278H700V207H774V280H835V340H1000V600H0Z" fill="<?= $palette[3] ?>"/>
  <path d="M0 430H1000V600H0Z" fill="<?= $palette[4] ?>"/>
  <g fill="<?= $palette[5] ?>"><?php for($i=0;$i<10;$i++): ?><path d="M<?= 37+$i*99 ?> 466v-36a20 20 0 0 1 40 0v36Z"/><?php endfor; ?></g>
  <?php else: ?>
  <path d="M0 365Q185 265 352 339T706 318T1000 297V600H0Z" fill="<?= $palette[2] ?>"/>
  <path d="M0 434Q238 299 478 403T1000 367V600H0Z" fill="<?= $palette[3] ?>"/>
  <path d="M0 502Q245 384 482 472T1000 429V600H0Z" fill="<?= $palette[4] ?>"/>
  <path d="M0 568Q270 461 538 545T1000 492V600H0Z" fill="<?= $palette[5] ?>"/>
  <g fill="none" stroke="<?= $palette[1] ?>" opacity=".4" stroke-width="1.5"><?php for($i=0;$i<4;$i++): ?><path d="M0 <?= 545+$i*18 ?>Q270 <?= 438+$i*18 ?> 538 <?= 522+$i*18 ?>T1000 <?= 469+$i*18 ?>"/><?php endfor; ?></g>
  <?php endif; ?>
 </svg>
 <?php
}
function nomadPoster(string $kind,string $label): void { ?><div class="nomad-poster"><?php nomadArtwork($kind); ?><span><?= e($label) ?></span></div><?php }
