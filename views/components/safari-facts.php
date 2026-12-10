<?php
declare(strict_types=1);
function safariQuickFacts(string $slug): void {
 $facts=safariFacts()[$slug]??null;if(!$facts)return;
 ?><section class="journey-facts" aria-label="Safari at a glance"><h2>At a glance</h2><dl><?php foreach(['departure'=>'Departure','return'=>'Return','ride'=>'Camel riding','meals'=>'Meals','night'=>'Overnight'] as $key=>$label): ?><div><dt><?= e($label) ?></dt><dd><?= e($facts[$key]) ?></dd></div><?php endforeach; ?></dl><p class="form-note">Indicative timings and arrangements from the operator's published itinerary. Confirm for your travel dates.</p></section><?php
}
function safariComparison(): void {
 ?><section class="wrap section comparison" id="compare" aria-labelledby="compare-heading"><div class="study-heading"><?php kicker('Find your fit'); ?><h2 id="compare-heading">Compare the journeys.</h2><p>Choose by time, meals and overnight arrangements. Ask us for your dates and current rates.</p></div><div class="comparison-scroll" tabindex="0" role="region" aria-label="Safari comparison table"><table><thead><tr><th scope="col">Experience</th><th scope="col">Departure</th><th scope="col">Return</th><th scope="col">Overnight</th><th scope="col">Meals</th></tr></thead><tbody><?php foreach(catalogue() as $slug=>$item): $f=safariFacts()[$slug]; ?><tr><th scope="row"><?php linkTo('/safaris/'.$slug.'/',$item[1]); ?></th><td><?= e($f['departure']) ?></td><td><?= e($f['return']) ?></td><td><?= e($f['night']) ?></td><td><?= e($f['meals']) ?></td></tr><?php endforeach; ?></tbody></table></div><p class="form-note">Timings are flexible and subject to confirmation.</p></section><?php
}
