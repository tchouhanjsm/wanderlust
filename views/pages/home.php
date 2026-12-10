<section class="boutique-hero" aria-labelledby="home-title">
 <div class="boutique-hero-media"><?php if(!photoMarkup('home/hero',true,'100vw')){nomadArtwork('desert');?><span class="visual-caption">Desert illustration</span><?php } ?></div>
 <div class="wrap boutique-hero-inner">
  <div class="boutique-hero-copy">
   <?php kicker('Jaisalmer · Rajasthan · India'); ?>
   <h1 id="home-title">A little closer<br>to the <em>desert.</em></h1>
   <p>Camel safaris, open-air nights and a guest house in the Golden City.</p>
   <div class="study-actions"><?php linkTo('/safaris/','Explore safaris','button');linkTo('/stay/#rooms','Discover rooms','button outline'); ?></div>
  </div>
 </div>
</section>
<section class="wrap welcome-note">
 <?php kicker('Welcome to Wanderlust'); ?>
 <h2>Slow down. Travel a little further.</h2>
 <p>Spend an afternoon among the dunes or a night beneath the stars. Explore Jaisalmer at your own pace, with accommodation and desert journeys arranged directly with our local team.</p>
</section>
<?php nomadTrips(true); ?>
<section class="wrap boutique-decision"><div><h2>Which journey is yours?</h2><p>Compare the time, meals and sleeping arrangements, or let us suggest an itinerary.</p></div><div class="actions"><?php linkTo('/safaris/#find-safari','Find my safari','button');linkTo('/safaris/#compare-heading','Compare journeys','textlink'); ?></div></section>
<section class="boutique-stay"><div class="wrap section study-stay"><?php editorialVisual('home/stay','city'); ?><div><?php kicker('Stay in Jaisalmer'); ?><h2>A quiet place<br>to return to.</h2><p>Make the Golden City your base for exploring sandstone streets, local sights and the Thar. Ask about accommodation for your dates and travelling group.</p><div class="study-actions"><?php linkTo('/stay/#rooms','Discover rooms','button'); ?></div></div></div></section>
<section class="wrap commercial-spread"><?php editorialVisual('packages/hero','night'); ?><div><?php kicker('Stay & safari'); ?><h2>City mornings.<br>Desert evenings.</h2><p>Combine your city stay with a sunset ride or an open-air overnight safari. Share your plans in one enquiry.</p><?php linkTo('/packages/','Explore stay & safari','button outline'); ?></div></section>
<section class="wrap section home-local"><div><?php kicker('Meet Wanderlust'); ?><h2>Rooted in Jaisalmer.</h2><p>Find us in Artist Colony, near Sunset Point. Speak directly with our team about camel safaris, stays and local excursions.</p><?php linkTo('/about/','About Wanderlust','textlink'); ?></div><div class="local-links"><h3>Beyond the dunes</h3><?php linkTo('/tours/','Sightseeing & village visits','textlink');linkTo('/guide/jaisalmer-two-or-three-days/','Two or three days in Jaisalmer','textlink');linkTo('/guide/','Travel field guide','textlink'); ?></div></section>
<section class="wrap home-faq"><h2>Before you travel.</h2><?php foreach([['Where do we sleep on an overnight safari?','The published overnight itineraries describe sleeping outdoors on cots with bedding. Ask the team about weather arrangements.'],['Can I return to Jaisalmer on the same day?','The sunset safari returns to Jaisalmer in the evening, after dinner. Confirm the return time for your date.'],['Does an enquiry confirm my booking?','No. The team confirms availability, arrangements, rates and terms directly.']] as [$q,$a]): ?><details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?></section>
<?php finder(); ?>
<section class="wrap welcome-note final-note"><h2>We look forward to welcoming you.</h2><?php linkTo('/contact/','Speak to our team','textlink'); ?></section>
