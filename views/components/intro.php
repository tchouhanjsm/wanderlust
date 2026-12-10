<?php
declare(strict_types=1);
function intro(string $label,string $title,string $desc): void { ?><section class="wrap intro"><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p></section><?php }
function nomadIntro(string $label,string $title,string $desc,string $kind,string $slot=''): void { ?><section class="wrap nomad-inner-hero"><div><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p></div><?php if($slot!=='')editorialVisual($slot,$kind,true);else editorialVisual('',$kind,true); ?></section><?php }
