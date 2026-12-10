<section class="wrap nomad-hero commercial-hero">
 <div class="nomad-copy">
  <?php kicker('Camel safaris & guest house · Jaisalmer'); ?>
  <h1>Desert days.<br><em>Starlit nights.</em></h1>
  <p>Ride into the Thar, watch the sun set over the dunes or spend a night beneath the open sky. Make Jaisalmer your home between adventures.</p>
  <div class="study-actions"><?php linkTo('/safaris/','Explore safaris','button');linkTo('/stay/#rooms','Discover rooms','button outline'); ?></div>
 </div>
 <?php editorialVisual('home/hero','desert',true); ?>
</section>
<?php finder();nomadTrips(true); ?>
<section class="wrap decision-banner">
 <div><?php kicker('Choose your experience'); ?><h2>Afternoon, overnight or private?</h2><p>Find a safari that fits the time you have. Compare departure times, meals, camel riding and sleeping arrangements.</p></div>
 <div class="actions"><?php linkTo('/safaris/#find-safari','Find my safari','button');linkTo('/safaris/#compare-heading','Compare journeys','textlink'); ?></div>
</section>
<section class="wrap section study-stay">
 <?php editorialVisual('home/stay','city'); ?>
 <div><?php kicker('Stay in the Golden City'); ?><h2>A place to rest in Jaisalmer.</h2><p>Spend time in the old city before heading into the dunes. Ask us about rooms for your dates, bedding preferences and the size of your group.</p><div class="study-actions"><?php linkTo('/stay/#rooms','Discover rooms','button'); ?></div></div>
</section>
<section class="wrap commercial-spread">
 <div><?php kicker('Stay & safari'); ?><h2>From the city<br>to the desert.</h2><p>Combine accommodation with a sunset ride or an open-air overnight safari. Share your dates once, and we’ll discuss how the journey fits together.</p><?php linkTo('/packages/','Explore stay & safari','button outline'); ?></div>
 <?php editorialVisual('packages/hero','night'); ?>
</section>
<section class="wrap section home-local">
 <div><?php kicker('Meet Wanderlust'); ?><h2>Based in Jaisalmer.</h2><p>Find us in Artist Colony, near Sunset Point. We arrange camel safaris, stays and local excursions. Speak to our team directly about your travel plans.</p><?php linkTo('/about/','About Wanderlust','textlink'); ?></div>
 <div class="local-links"><h3>Explore Jaisalmer</h3><?php linkTo('/tours/','Sightseeing & village visits','textlink');linkTo('/guide/jaisalmer-two-or-three-days/','Two or three days in Jaisalmer','textlink');linkTo('/guide/','Travel field guide','textlink'); ?></div>
</section>
<section class="wrap home-faq">
 <h2>Good to know.</h2>
 <?php foreach([['Where do we sleep on an overnight safari?','The published overnight itineraries describe sleeping outdoors on cots with bedding. Ask the team about weather arrangements.'],['Can I return to Jaisalmer on the same day?','The sunset safari returns to Jaisalmer in the evening, after dinner. Confirm the return time for your date.'],['Does an enquiry confirm my booking?','No. The team confirms availability, arrangements, rates and terms directly.']] as [$q,$a]): ?><details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?>
</section>
<section class="wrap decision-banner final-contact"><div><h2>Planning a trip to Jaisalmer?</h2><p>Share your dates and preferences with our local team.</p></div><?php linkTo('/enquiry/','Plan your trip','button'); ?></section>
