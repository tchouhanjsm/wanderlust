<?php
declare(strict_types=1);
/** Homepage-only design studies. No alternate booking logic or business data. */
function previewTheme(mixed $value): string {
 return is_string($value)&&in_array($value,['expedition','atlas','nomad'],true)?$value:'shizuka';
}
function themeNames(): array {return ['shizuka'=>'Shizuka','expedition'=>'Thar Expedition','atlas'=>'The Desert Atlas','nomad'=>'Nomad Club'];}
function themeArt(string $theme): void {
 if($theme==='expedition'): ?>
 <svg class="study-art expedition-art" viewBox="0 0 1200 680" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="1200" height="680" fill="#17211f"/><circle cx="920" cy="183" r="112" fill="#d8a36c"/><path d="M0 395 Q320 180 606 393T1200 320V680H0Z" fill="#293b35"/><path d="M0 472 Q250 281 552 478T1200 419V680H0Z" fill="#57634f"/><path d="M0 558 Q300 352 655 550T1200 488V680H0Z" fill="#9c7954"/><?php for($i=0;$i<11;$i++): ?><path d="M-30 <?= 560+$i*17 ?>Q300 <?= 350+$i*17 ?> 655 <?= 552+$i*17 ?>T1230 <?= 488+$i*17 ?>" fill="none" stroke="#d2ad7a" opacity=".35"/><?php endfor; ?><g fill="#f1dfbb" opacity=".8"><circle cx="720" cy="81" r="2"/><circle cx="1052" cy="99" r="1.7"/><circle cx="1130" cy="239" r="2"/><circle cx="612" cy="143" r="1.5"/></g></svg>
 <?php elseif($theme==='atlas'): ?>
 <svg class="study-art atlas-art" viewBox="0 0 760 430" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="760" height="430" fill="#e5e9e3"/><g stroke="#9aaca8" opacity=".55" fill="none"><?php for($i=0;$i<10;$i++): ?><path d="M<?= -200+$i*32 ?> -15Q<?= 40+$i*32 ?> 105 <?= 5+$i*32 ?> 230T<?= 280+$i*32 ?> 450"/><?php endfor; ?></g><circle cx="551" cy="160" r="104" fill="#d7a06e"/><path d="M-5 324Q175 183 377 302T765 250V430H-5Z" fill="#70847d"/><path d="M-5 370Q183 246 395 368T765 310V430H-5Z" fill="#435c5b"/><path d="M65 361Q220 246 385 335T679 240" stroke="#f5e7d1" stroke-width="2.5" stroke-dasharray="5 9" fill="none"/><circle cx="65" cy="361" r="5" fill="#f5e7d1"/><circle cx="679" cy="240" r="5" fill="#f5e7d1"/></svg>
 <?php else: ?>
 <svg class="study-art nomad-art" viewBox="0 0 600 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="600" height="600" fill="#bc6244"/><path d="M83 600V270a217 217 0 0 1 434 0V600Z" fill="#e8d3a8"/><circle cx="300" cy="222" r="76" fill="#b85a3d"/><path d="M83 395Q190 280 311 390T517 354V600H83Z" fill="#d3a371"/><path d="M83 458Q203 339 323 464T517 427V600H83Z" fill="#946142"/><path d="M83 522Q196 410 324 527T517 484V600H83Z" fill="#3e4b3d"/><?php for($i=0;$i<5;$i++): ?><path d="M83 <?= 528+$i*16 ?>Q196 <?= 410+$i*16 ?> 324 <?= 527+$i*16 ?>T517 <?= 484+$i*16 ?>" fill="none" stroke="#d2af79" opacity=".55"/><?php endfor; ?></svg>
 <?php endif;
}
function studyLinks(): void { ?><div class="study-actions"><?php linkTo('/safaris/','Explore desert safaris','button');linkTo('/stay/','Find a place to stay','textlink'); ?></div><?php }
function studyTrips(string $class): void { ?><section class="wrap section study-trips <?= e($class) ?>"><div class="study-heading"><?php kicker('Choose your time in the Thar'); ?><h2>Journeys worth taking.</h2><p>From sunset to an open-air night or a longer desert journey.</p></div><div class="study-catalogue"><?php foreach(catalogue() as $slug=>$p): ?><article><p class="study-meta"><?= e($p[2]) ?></p><h3><?= e($p[1]) ?></h3><p><?= e($p[3]) ?></p><?php linkTo('/safaris/'.$slug.'/','View experience','textlink'); ?></article><?php endforeach; ?></div></section><?php }
function studyStay(): void { ?><section class="wrap section study-stay"><div><?php kicker('Jaisalmer / accommodation'); ?><h2>Somewhere to come back to.</h2></div><div><p>Make the Golden City your base. Ask about a guest house stay before or after your safari, or plan both in a single request.</p><div class="study-actions"><?php linkTo('/stay/','Explore the stay','textlink');linkTo(urlEnquiry('combined'),'Stay & safari','button outline'); ?></div></div></section><?php }
function themeHome(string $theme): void {
 if($theme==='expedition'): ?>
 <section class="expedition-hero"><div class="expedition-scene"><?php themeArt($theme); ?></div><div class="wrap expedition-copy"><?php kicker('Wanderlust / Jaisalmer, India'); ?><h1>Go where<br>the desert<br><em>takes you.</em></h1><p>Local-led camel safaris, open-air desert nights and a place to stay in Jaisalmer.</p><?php studyLinks(); ?></div><div class="wrap study-index"><span>THAR DESERT / RAJASTHAN</span><span>Illustrated landscape</span></div></section>
 <div class="expedition-strip wrap"><span>01 / SUNSET</span><span>02 / OVERNIGHT</span><span>03 / MULTI-DAY</span><span>04 / PRIVATE</span></div>
 <?php finder();studyTrips('expedition-trips');studyStay(); ?>
 <?php elseif($theme==='atlas'): ?>
 <section class="wrap atlas-hero"><div class="atlas-mast"><?php kicker('The travel edition / Jaisalmer'); ?><span>RAJASTHAN · INDIA</span></div><h1>A field guide to<br><em>the open Thar.</em></h1><div class="atlas-spread"><div class="atlas-image"><?php themeArt($theme); ?><small>Illustrated desert landscape / not a route map</small></div><div class="atlas-intro"><span class="edition">01 / EXPLORE</span><h2>Follow the horizon.</h2><p>Desert safaris with local people, welcoming guest house stays and cultural journeys around Jaisalmer.</p><?php studyLinks(); ?></div></div></section>
 <?php studyTrips('atlas-trips'); ?><section class="atlas-finder"><?php finder(); ?></section><?php studyStay(); ?>
 <?php else: ?>
 <section class="wrap nomad-hero"><div class="nomad-copy"><?php kicker('An invitation to wander / Jaisalmer'); ?><h1>Good days.<br>Wild nights.<br><em>Desert ways.</em></h1><p>Come for Jaisalmer. Stay for the desert. Discover camel safaris, open-air nights and a guest house to return to.</p><?php studyLinks(); ?></div><div class="nomad-poster"><?php themeArt($theme); ?><span>WANDERLUST / THAR STUDY</span></div></section>
 <section class="nomad-ribbon"><div class="wrap"><strong>Stay curious.</strong><span>Sunset rides · Nights under the sky · Private journeys</span><?php linkTo('/tours/','Discover Jaisalmer','textlink'); ?></div></section>
 <?php studyStay();finder();studyTrips('nomad-trips'); ?>
 <?php endif; ?>
 <section class="study-close"><div class="wrap"><?php kicker('Direct with Wanderlust'); ?><h2>Make the journey yours.</h2><p>Tell us your dates. We will confirm availability and arrangements personally.</p><?php linkTo('/enquiry/','Request a booking','button'); ?></div></section>
 <?php
}
function themeSwitcher(string $theme): void { ?><aside class="theme-switcher wrap" aria-label="Owner design previews"><p>Design study · homepage only</p><nav aria-label="Compare themes"><?php foreach(themeNames() as $key=>$name): ?><a href="/?theme=<?= e($key) ?>"<?= $theme===$key?' aria-current="page"':'' ?>><?= e($name) ?></a><?php endforeach; ?></nav></aside><?php }
