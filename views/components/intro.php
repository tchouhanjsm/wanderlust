<?php
declare(strict_types=1);
function intro(string $label,string $title,string $desc): void { ?><section class="wrap intro"><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p></section><?php }
function nomadIntro(string $label,string $title,string $desc,string $kind,string $slot='',array $actions=[]): void { if($slot===''){intro($label,$title,$desc);return;} ?><section class="wrap nomad-inner-hero"><div><?php kicker($label); ?><h1><?= e($title) ?></h1><p class="lede"><?= e($desc) ?></p><?php if($actions): ?><div class="actions"><?php foreach($actions as [$href,$label,$class])linkTo($href,$label,$class); ?></div><?php endif; ?></div><?php editorialVisual($slot,$kind,true); ?></section><?php }
