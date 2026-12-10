<?php intro('Food & hospitality','Food in Jaisalmer and the desert.','Meals are part of the desert journey. Explore the published safari inclusions and speak with our team about dining arrangements during your stay.'); ?>
<section class="wrap section retreat-spread study-stay">
<?php editorialVisual('food/hero','desert'); ?>
<div><h2>Dining during your stay.</h2><p>Ask our team about available dining arrangements, meal times and dietary requirements when planning your accommodation.</p><?php linkTo('/contact/','Ask about food and dining','button outline'); ?></div></section>
<section class="wrap section"><div class="study-heading"><h2>Meals on safari.</h2><p>Inclusions vary by journey. Confirm the arrangements for your dates.</p></div><div class="food-meals"><?php foreach(safariFacts() as $slug=>$facts): ?><article><h3><?= e(catalogue()[$slug][1]) ?></h3><p><?= e($facts['meals']) ?></p><?php linkTo('/safaris/'.$slug.'/','Explore '.catalogue()[$slug][1],'textlink'); ?></article><?php endforeach; ?></div></section>
<section class="wrap section guide-content"><h2>Dietary requirements</h2><p>Please discuss allergies, dietary preferences and any special requirements with the team before confirming your journey.</p><?php linkTo('/contact/','Contact us','button'); ?></section>
<?php photoGallery(['food/01','food/02','food/03'],'Food and dining'); ?>
