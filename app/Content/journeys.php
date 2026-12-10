<?php
declare(strict_types=1);
function tourPages(): array {
 return [
 'cultural-sightseeing'=>['label'=>'Cultural journeys','title'=>'Jaisalmer sightseeing & culture','description'=>'Discover the city with a locally planned cultural tour.','body'=>'Discuss the places and stories you would like to explore. The team can tailor the sightseeing arrangements to your time and interests.','questions'=>['Your preferred date and available time','Places or interests you would like to include','Group size and any mobility needs']],
 'desert-villages'=>['label'=>'Village visits','title'=>'Meet the desert beyond the dunes','description'=>'Ask about visits to desert villages and local life.','body'=>'Wanderlust offers village visits as part of its tailored desert journeys. Confirm the route and arrangements with the team; respect local homes and ask before photographing people.','questions'=>['Whether to combine with a safari','Preferred length of visit','Interests and group size']],
 'transfers'=>['label'=>'Transfers & excursions','title'=>'Travel around Jaisalmer','description'=>'Arrange private transport and excursions with the local team.','body'=>'Discuss your pickup and drop-off locations, luggage, timing and preferred route before confirming. No fixed fare or scheduled transport is advertised here.','questions'=>['Pickup and drop-off points','Travel date and time','Passengers and luggage']]
 ];
}
function guidePages(): array {
 return [
 'desert-preparation'=>['label'=>'Field notes / 01','title'=>'Prepare for the desert','description'=>'Practical questions to consider before a camel safari or open-air overnight journey.','sections'=>[
 ['Dress for the conditions','Pack sun protection, comfortable shoes and layers. Ask the operator about current weather and overnight conditions before your trip.'],
 ['Sleeping outdoors','On the published overnight itineraries, guests sleep outdoors on cots with bedding. Ask what is supplied, what you should bring and how weather changes are handled.'],
 ['Comfort and dietary needs','Discuss dietary requirements, riding experience, mobility and any concerns with the guide before booking. Ask how water, meals and rest stops are arranged.']]],
 'choose-your-safari'=>['label'=>'Field notes / 02','title'=>'Choose your desert journey','description'=>'Match your time and travel preferences to the different safari options.','sections'=>[
 ['A shorter escape','The sunset itinerary returns to Jaisalmer after the evening meal. Ask about seasonal departure times and your onward plans.'],
 ['A night under the sky','Half-day and full-day overnight trips both include an open-air night; the full-day option starts earlier. Compare the amount of riding and rest with the team.'],
 ['More time or a private route','The two-day trip spends more time in the desert. Private arrangements can be discussed around your group and interests.']]],
 'jaisalmer-two-or-three-days'=>['label'=>'Field notes / 03','title'=>'Jaisalmer in two or three days','description'=>'A flexible plan for the Golden City and a journey into the Thar.','sections'=>[
 ['Day one · The city','Allow time for Jaisalmer Fort, Patwon Ki Haveli and Gadisar Lake. Explore at your own pace, with breaks between visits. Check local opening hours before setting out.'],
 ['Day two · The desert','Choose an afternoon safari returning that evening if you have limited time, or stay in the desert overnight if your next departure allows it. Discuss a morning start for a longer journey.'],
 ['An extra day · Slow down','Keep the third day flexible for your return, sightseeing you missed, or a private village visit. Leave a buffer for your onward train, flight or road journey.']], 'related'=>['/stay/'=>'Find accommodation','/tours/cultural-sightseeing/'=>'Explore cultural tours','/safaris/'=>'Compare desert safaris'],'source'=>['https://www.tourism.rajasthan.gov.in/jaisalmer.html','Rajasthan Tourism: Jaisalmer']],
 'travelling-thoughtfully'=>['label'=>'Field notes / 04','title'=>'Travel thoughtfully in the Thar','description'=>'Simple ways to respect people, animals and the landscape during a desert journey.','sections'=>[
 ['Respect village life','Ask permission before photographing people or entering private spaces. Follow local guidance on dress and visiting religious sites.'],
 ['Look after the landscape','Carry your rubbish back, avoid leaving plastic in the dunes and keep a respectful distance from wildlife. Take only photographs, not souvenirs from the landscape.'],
 ['Care for the camels','Discuss riding comfort, breaks and animal welfare with the guide before setting out. Speak up if you feel uncomfortable; ask about alternatives that fit your group.']], 'related'=>['/tours/desert-villages/'=>'Explore village visits','/guide/desert-preparation/'=>'Prepare for the desert','/safaris/private-desert-safari/'=>'Discuss a private route']]
 ];
}
