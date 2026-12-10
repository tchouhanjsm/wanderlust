<?php
declare(strict_types=1);
function experienceJourney(string $slug): void {
 $item=safariExperience()[$slug]??null;if(!$item)return;
 ?><section class="journey-story" aria-labelledby="journey-heading"><h2 id="journey-heading">Your journey.</h2><ol class="journey-timeline"><?php foreach($item['stages'] as $i=>[$title,$copy]): ?><li><span class="stage-number" aria-hidden="true"><?= str_pad((string)($i+1),2,'0',STR_PAD_LEFT) ?></span><div><h3><?= e($title) ?></h3><p><?= e($copy) ?></p></div></li><?php endforeach; ?></ol></section>
 <section class="journey-answer"><h2><?= e($item['question']) ?></h2><p><?= e($item['answer']) ?></p></section><?php
}
function relatedSafari(string $slug): void {
 $related=safariExperience()[$slug]['related']??'';$item=catalogue()[$related]??null;if(!$item)return;
 ?><section class="wrap related-journey"><div><?php kicker('Another way to wander'); ?><h2><?= e($item[1]) ?></h2><p><?= e($item[3]) ?></p></div><?php linkTo('/safaris/'.$related.'/','Explore this alternative','button outline'); ?></section><?php
}
