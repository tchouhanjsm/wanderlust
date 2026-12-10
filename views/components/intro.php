<?php
declare(strict_types=1);
function intro(string $label,string $title,string $desc): void { ?><section class="wrap intro"><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p></section><?php }
function nomadIntro(string $label,string $title,string $desc,string $kind): void { ?><section class="wrap nomad-inner-hero"><div><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p></div><?php nomadPoster($kind,'WANDERLUST / ILLUSTRATED STUDY'); ?></section><?php }
