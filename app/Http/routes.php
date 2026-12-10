<?php
declare(strict_types=1);
function routes(): array {
 $entries=[
 '/' => ['Guest house & desert safaris','Explore Jaisalmer accommodation and desert journeys.','home'],
 '/safaris/' => ['Desert safaris','Choose a camel safari in the Thar Desert.','safaris'],
 '/stay/' => ['Accommodation','Enquire about staying in Jaisalmer.','stay'],
 '/packages/' => ['Stay and safari','Coordinate a city stay and desert journey.','packages'],
 '/tours/' => ['Local tours','Explore cultural and sightseeing tours in Jaisalmer.','tours'],
 '/contact/' => ['Contact','Contact Wanderlust in Jaisalmer.','contact'],
 '/enquiry/' => ['Enquire','Request a direct booking with Wanderlust.','enquiry'],
 '/about/' => ['About Wanderlust','Meet the local Jaisalmer desert travel operator.','about'],
 '/getting-here/' => ['Getting here','Arrival and contact information for Wanderlust.','getting-here'],
 '/guide/' => ['Field guide','Practical planning for your desert journey.','guide-index'],
 '/booking-information/' => ['Booking information','How direct requests, payment and changes are arranged.','booking-info'],
 '/privacy/' => ['Privacy information','How the website handles booking request details.','privacy']
 ];
 $result=[];foreach($entries as $path=>[$title,$description,$view])$result[$path]=compact('title','description','view');
 foreach(catalogue() as $slug=>$p)$result['/safaris/'.$slug.'/']=['title'=>$p[1],'description'=>$p[3],'view'=>'safari-detail','slug'=>$slug,'safari'=>$p];
 foreach(tourPages() as $slug=>$tour)$result['/tours/'.$slug.'/']=['title'=>$tour['title'],'description'=>$tour['description'],'view'=>'tour-detail','slug'=>$slug,'tour'=>$tour];
 foreach(guidePages() as $slug=>$guide)$result['/guide/'.$slug.'/']=['title'=>$guide['title'],'description'=>$guide['description'],'view'=>'guide-detail','guide'=>$guide];
 foreach(approvedRooms() as $slug=>$room)$result['/stay/'.$slug.'/']=['title'=>$room['name'].' in Jaisalmer','description'=>$room['description'],'view'=>'room-detail','slug'=>$slug,'room'=>$room];
 return $result;
}
function footerLinks(): array {return ['/safaris/'=>'Safaris','/stay/'=>'Accommodation','/tours/'=>'Tours','/packages/'=>'Stay & safari','/about/'=>'About','/guide/'=>'Field guide','/getting-here/'=>'Getting here','/contact/'=>'Contact','/booking-information/'=>'Booking information','/privacy/'=>'Privacy information'];}
