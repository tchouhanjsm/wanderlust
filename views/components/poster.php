<?php
declare(strict_types=1);
function nomadArtwork(string $kind='desert'): void {
 $palette=match($kind){'night'=>['#39473e','#d6c9a5','#eee0b5','#758170','#566553','#263b32'],'city'=>['#b85e42','#efdbb7','#b85e42','#d7ae78','#a9794e','#6a5940'],default=>['#bc6244','#e8d3a8','#b85a3d','#d3a371','#946142','#3e4b3d']};
 ?>
 <svg class="poster-art" viewBox="0 0 600 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="600" height="600" fill="<?= $palette[0] ?>"/><path d="M83 600V270a217 217 0 0 1 434 0V600Z" fill="<?= $palette[1] ?>"/><circle cx="300" cy="222" r="76" fill="<?= $palette[2] ?>"/>
 <?php if($kind==='city'): ?><g fill="<?= $palette[3] ?>"><path d="M83 600V365h55v-72h45v28h52v-90h54v40h53v-66h57v84h60v-35h58v246Z"/><path d="M83 600V425h434v175Z" fill="<?= $palette[4] ?>"/><g fill="<?= $palette[5] ?>"><?php for($i=0;$i<7;$i++): ?><path d="M<?= 113+$i*56 ?> 460v-24a12 12 0 0 1 24 0v24Z"/><?php endfor; ?></g></g>
 <?php else: ?><path d="M83 395Q190 280 311 390T517 354V600H83Z" fill="<?= $palette[3] ?>"/><path d="M83 458Q203 339 323 464T517 427V600H83Z" fill="<?= $palette[4] ?>"/><path d="M83 522Q196 410 324 527T517 484V600H83Z" fill="<?= $palette[5] ?>"/><?php for($i=0;$i<5;$i++): ?><path d="M83 <?= 528+$i*16 ?>Q196 <?= 410+$i*16 ?> 324 <?= 527+$i*16 ?>T517 <?= 484+$i*16 ?>" fill="none" stroke="#d2af79" opacity=".55"/><?php endfor; ?><?php endif; ?></svg>
 <?php
}
function nomadPoster(string $kind,string $label): void { ?><div class="nomad-poster"><?php nomadArtwork($kind); ?><span><?= e($label) ?></span></div><?php }
