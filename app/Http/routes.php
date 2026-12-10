<?php
declare(strict_types=1);
function routes(): array {
 $entries=[
 '/' => ['Camel safaris & guest house','Explore sunset and overnight camel safaris in the Thar Desert, private journeys and guest house stays in Jaisalmer. Enquire directly with Wanderlust.','home'],
 '/safaris/' => ['Desert safaris','Compare sunset, overnight, full-day, two-day and private camel safaris in the Thar Desert. See timings, meals, riding and sleeping arrangements.','safaris'],
 '/stay/' => ['Guest house accommodation','Plan a guest house stay in Jaisalmer before or after a camel safari. Ask about room options, bedding and current rates for your travel dates.','stay'],
 '/packages/' => ['Stay and safari','Combine your Jaisalmer accommodation and a sunset or overnight camel safari in one direct enquiry. Plan your city and desert journey.','packages'],
 '/tours/' => ['Local tours','Explore Jaisalmer sightseeing, village visits and private transfers. Discuss routes, travel dates and group arrangements with Wanderlust.','tours'],
 '/food/' => ['Food in Jaisalmer & the desert','Discover meals on Wanderlust desert journeys and ask about dining arrangements during your Jaisalmer stay.','food'],
 '/cancellation-refund-policy/' => ['Cancellation & refund policy','Information about requesting changes, cancellations and refunds for Wanderlust bookings.','cancellation-refund'],
 '/contact/' => ['Contact us','Contact Wanderlust in Jaisalmer.','contact'],
 '/enquiry/' => ['Enquire','Request a direct booking with Wanderlust.','enquiry'],
 '/about/' => ['About us','Meet the local Jaisalmer desert travel operator.','about'],
 '/getting-here/' => ['Getting here','Arrival and contact information for Wanderlust.','getting-here'],
 '/guide/' => ['Blog & travel field guide','Practical Jaisalmer travel articles and desert journey planning.','guide-index'],
 '/booking-information/' => ['Booking information','How direct requests, payment and changes are arranged.','booking-info'],
 '/privacy/' => ['Privacy policy','How the website handles booking request details.','privacy']
 ];
 $result=[];foreach($entries as $path=>[$title,$description,$view])$result[$path]=compact('title','description','view');
 foreach(catalogue() as $slug=>$p)$result['/safaris/'.$slug.'/']=['title'=>$p[1],'description'=>$p[3],'view'=>'safari-detail','slug'=>$slug,'safari'=>$p];
 foreach(tourPages() as $slug=>$tour)$result['/tours/'.$slug.'/']=['title'=>$tour['title'],'description'=>$tour['description'],'view'=>'tour-detail','slug'=>$slug,'tour'=>$tour];
 foreach(guidePages() as $slug=>$guide)$result['/guide/'.$slug.'/']=['title'=>$guide['title'],'description'=>$guide['description'],'view'=>'guide-detail','guide'=>$guide];
 foreach(approvedRooms() as $slug=>$room)$result['/stay/'.$slug.'/']=['title'=>$room['name'].' in Jaisalmer','description'=>$room['description'],'view'=>'room-detail','slug'=>$slug,'room'=>$room];
 return $result;
}
function mainNavigation(): array {return ['/about/'=>'About us','/stay/'=>'Stay','/food/'=>'Food','/safaris/'=>'Safari','/tours/'=>'Tours','/guide/'=>'Blog','/contact/'=>'Contact us'];}
function policyLinks(): array {return ['/privacy/'=>'Privacy policy','/cancellation-refund-policy/'=>'Cancellation & refund policy'];}
function footerLinks(): array {return mainNavigation()+['/packages/'=>'Stay & safari','/getting-here/'=>'Getting here','/booking-information/'=>'Booking information']+policyLinks();}
