<?php
declare(strict_types=1);
function safariQuickFacts(string $slug): void {
 $facts=safariFacts()[$slug]??null;if(!$facts)return;
 ?><section class="journey-facts" aria-label="Safari at a glance"><h2>At a glance</h2><dl><?php foreach(['departure'=>'Departure','return'=>'Return','ride'=>'Camel riding','meals'=>'Meals','night'=>'Overnight'] as $key=>$label): ?><div><dt><?= e($label) ?></dt><dd><?= e($facts[$key]) ?></dd></div><?php endforeach; ?></dl><p class="form-note">Indicative timings and arrangements from the operator's published itinerary. Confirm for your travel dates.</p></section><?php
}
function safariComparison(): void {
 ?><section class="wrap section comparison" aria-labelledby="compare-heading"><div class="study-heading"><?php kicker('Find your fit'); ?><h2 id="compare-heading">Compare the journeys.</h2><p>Find the right duration, sleeping arrangement and amount of riding for your trip. Rates are confirmed directly.</p></div><div class="comparison-scroll" tabindex="0" role="region" aria-label="Safari comparison table"><table><thead><tr><th scope="col">Experience</th><th scope="col">Departure</th><th scope="col">Return</th><th scope="col">Overnight</th><th scope="col">Meals</th><th scope="col">Riding / suitability</th><th scope="col">Arrangement / rates</th></tr></thead><tbody><?php foreach(catalogue() as $slug=>$item): $f=safariFacts()[$slug]; ?><tr><th scope="row"><?php linkTo('/safaris/'.$slug.'/',$item[1]); ?><p class="form-note"><?= e($item[2]) ?></p></th><td><?= e($f['departure']) ?></td><td><?= e($f['return']) ?></td><td><?= e($f['night']) ?></td><td><?= e($f['meals']) ?></td><td><?= e($f['ride']) ?>. <?= e(safariExperience()[$slug]['fit']) ?></td><td><?= $slug==='private-desert-safari'?'Private, by arrangement':'Ask about group arrangements' ?>. Rates on enquiry.</td></tr><?php endforeach; ?></tbody></table></div>
 <div class="comparison-mobile" aria-label="Safari comparison">
 <?php foreach(catalogue() as $slug=>$item): $f=safariFacts()[$slug]; ?>
 <article><h3><?= e($item[1]) ?></h3><p class="study-meta"><?= e($item[2]) ?></p>
 <dl><?php foreach(['night'=>'Overnight','departure'=>'Departure','return'=>'Return'] as $key=>$label): ?><div><dt><?= e($label) ?></dt><dd><?= e($f[$key]) ?></dd></div><?php endforeach; ?></dl>
 <details><summary>Meals, riding & group arrangements</summary><dl><div><dt>Meals</dt><dd><?= e($f['meals']) ?></dd></div><div><dt>Riding</dt><dd><?= e($f['ride']) ?></dd></div><div><dt>Good for</dt><dd><?= e(safariExperience()[$slug]['fit']) ?></dd></div><div><dt>Group</dt><dd><?= $slug==='private-desert-safari'?'Private, by arrangement':'Confirm group arrangements' ?></dd></div><div><dt>Rates</dt><dd>On enquiry</dd></div></dl></details>
 <?php linkTo('/safaris/'.$slug.'/','View '.$item[1],'textlink'); ?></article>
 <?php endforeach; ?>
 </div><p class="form-note">Timings are flexible and subject to confirmation.</p></section><?php
}
