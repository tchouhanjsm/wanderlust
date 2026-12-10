<?php
declare(strict_types=1);
function roomVisual(string $slot,bool $priority=false): void {
 ?><div class="room-visual"><?php if(!photoMarkup($slot,$priority)){nomadArtwork('city');?><span class="room-art-label">Illustration</span><?php } ?></div><?php
}
function roomCard(string $slug,array $room): void {
 ?><article class="room-card"><?php roomVisual('rooms/'.$slug.'/hero'); ?><div class="room-copy"><h3><?= e($room['name']) ?></h3><p><?= e($room['description']) ?></p><p class="room-meta">Up to <?= $room['occupancy'] ?> guests · <?= e($room['beds']) ?></p><?php linkTo('/stay/'.$slug.'/','Discover '.$room['name'],'textlink'); ?></div></article><?php
}
function roomCatalogue(): void {
 $rooms=approvedRooms();
 ?><section class="wrap section room-catalogue" id="rooms"><div class="study-heading"><?php kicker('Accommodation'); ?><h2>Find your room.</h2><p>Discuss your accommodation preferences for your visit.</p></div><?php if($rooms): ?><div class="room-grid"><?php foreach($rooms as $slug=>$room)roomCard($slug,$room); ?></div><?php else: ?><div class="room-enquiry-empty"><h3>Tell us about your stay.</h3><p>Share your dates, group size and room preferences. We’ll confirm suitable room options, bedding, facilities and rates directly.</p><div class="actions"><?php linkTo(urlEnquiry('stay'),'Ask about rooms','button');linkTo('/packages/','Add a desert journey','textlink'); ?></div></div><?php endif; ?></section><?php
}
