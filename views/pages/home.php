<section class="retreat-hero commercial-hero" aria-labelledby="home-heading">
 <?php panoramicHero(); ?>
 <div class="wrap retreat-hero-inner">
  <div class="retreat-hero-copy">
   <?php kicker('Jaisalmer · Rajasthan'); ?>
   <h1 id="home-heading">Desert days.<br><em>Starlit nights.</em></h1>
   <p>Camel safaris in the Thar. Guest house stays in the Golden City. Discover Jaisalmer at your own pace.</p>
   <div class="actions"><?php linkTo('/safaris/','Explore safaris','button');linkTo('/stay/#rooms','Discover rooms','button outline'); ?></div>
  </div>
 </div>
</section>
<section class="wrap retreat-welcome">
 <?php kicker('Welcome to Wanderlust'); ?>
 <h2>Between the dunes<br>and the Golden City.</h2>
 <p>Spend an afternoon on camelback, share dinner in the dunes or sleep beneath the open sky. Return to Jaisalmer for a stay in the city, or plan the two together.</p>
 <?php linkTo('/about/','Meet Wanderlust','textlink'); ?>
</section>
<section class="retreat-plan" aria-label="Plan your dates"><?php finder(); ?></section>
<?php nomadTrips(true); ?>
<section class="retreat-band">
 <div class="wrap retreat-band-inner"><div><?php kicker('Find your safari'); ?><h2>How much time do you have?</h2><p>Compare sunset rides, open-air nights and private journeys, then choose an experience that fits your travel plans.</p></div><div class="actions"><?php linkTo('/safaris/#find-safari','Find my safari','button');linkTo('/safaris/#compare-heading','Compare journeys','textlink'); ?></div></div>
</section>
<section class="wrap section study-stay retreat-spread">
 <?php editorialVisual('home/stay','city'); ?>
 <div><?php kicker('Stay in Jaisalmer'); ?><h2>A place to<br>come back to.</h2><p>Explore the sandstone streets, havelis and lake. Ask our team about accommodation for your dates and the size of your group.</p><div class="actions"><?php linkTo('/stay/#rooms','Discover rooms','button'); ?></div></div>
</section>
<section class="wrap commercial-spread retreat-spread">
 <div><?php kicker('Stay & safari'); ?><h2>One trip.<br>Two worlds.</h2><p>Combine your city stay with an afternoon in the dunes or an overnight safari. Share your dates in one enquiry.</p><?php linkTo('/packages/','Explore stay & safari','button outline'); ?></div>
 <?php editorialVisual('packages/hero','night'); ?>
</section>
<section class="wrap section home-local">
 <div><?php kicker('Explore the Golden City'); ?><h2>Beyond the dunes.</h2><p>Wanderlust is based in Artist Colony, near Sunset Point. Discover local sightseeing, village visits and practical travel advice.</p></div>
 <div class="local-links"><h3>Plan your time in Jaisalmer</h3><?php linkTo('/tours/','Sightseeing & village visits','textlink');linkTo('/guide/jaisalmer-two-or-three-days/','Two or three days in Jaisalmer','textlink');linkTo('/guide/','Travel field guide','textlink'); ?></div>
</section>
<section class="wrap home-faq">
 <h2>Good to know.</h2>
 <?php foreach([['Where do we sleep on an overnight safari?','The published overnight itineraries describe sleeping outdoors on cots with bedding. Ask the team about weather arrangements.'],['Can I return to Jaisalmer on the same day?','The sunset safari returns to Jaisalmer in the evening, after dinner. Confirm the return time for your date.'],['Does an enquiry confirm my booking?','No. The team confirms availability, arrangements, rates and terms directly.']] as [$q,$a]): ?><details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details><?php endforeach; ?>
</section>
<section class="retreat-band retreat-final"><div class="wrap retreat-band-inner"><div><h2>Make Jaisalmer your next journey.</h2><p>Share your dates and preferences with our team.</p></div><?php linkTo('/enquiry/','Plan your trip','button'); ?></div></section>
