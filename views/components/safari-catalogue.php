<?php
declare(strict_types=1);
function nomadTrips(bool $homepage=false): void {
 $items=catalogue();
 if($homepage)$items=array_intersect_key($items,array_flip(['sunset-camel-safari','overnight-camel-safari','private-desert-safari']));
 ?>
 <section class="wrap section nomad-trips<?= $homepage?' home-trips':'' ?>" id="journeys">
  <div class="study-heading"><?php kicker($homepage?'Desert experiences':'The safari collection'); ?>
   <h2><?= $homepage?'Journeys into the Thar.':'Five ways into the Thar.' ?></h2>
   <p><?= $homepage?'An evening in the dunes, a night under the open sky or a private journey of your own.':'Compare the published journeys, from an afternoon ride to a two-day adventure.' ?></p>
  </div>
  <div class="study-catalogue">
   <?php foreach($items as $slug=>$p): $f=safariFacts()[$slug]; ?>
    <article>
     <div class="trip-photo"><?php if(!photoMarkup('safaris/'.$slug.'/card',false,'(max-width: 650px) 100vw, 33vw')){nomadArtwork(str_contains($slug,'overnight')||str_contains($slug,'2-day')?'night':'desert');?><span class="room-art-label">Illustration</span><?php } ?></div>
     <div class="trip-top"><span class="trip-number" aria-hidden="true"><?= str_pad((string)(array_search($slug,array_keys(catalogue()),true)+1),2,'0',STR_PAD_LEFT) ?></span><p class="study-meta"><?= e($p[2]) ?></p></div>
     <h3><?= e($p[1]) ?></h3><p><?= e($p[3]) ?></p>
     <p class="trip-inclusions"><?= $slug==='private-desert-safari'?'Route and timing by arrangement':e($f['night']) ?></p>
     <a class="textlink" href="/safaris/<?= e($slug) ?>/" aria-label="View experience: <?= e($p[1]) ?>">Explore safari <span aria-hidden="true">→</span></a>
    </article>
   <?php endforeach; ?>
  </div>
  <?php if($homepage): ?><p class="all-journeys"><?php linkTo('/safaris/','Explore all five safaris','button outline'); ?></p><?php endif; ?>
 </section>
 <?php
}
