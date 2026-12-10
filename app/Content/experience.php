<?php
declare(strict_types=1);

/** Guest-facing distinctions and practical itinerary; the operator confirms arrangements. */
function safariExperience(): array {
 return [
  'sunset-camel-safari'=>['fit'=>'A desert afternoon without an overnight stay.','stages'=>[
   ['Meet your camel','Get comfortable in the saddle with guidance before setting off.'],
   ['Into the dunes','Ride through the desert before stopping for sunset and tea.'],
   ['Dinner under the sky','Share a campfire meal before returning to Jaisalmer.']
  ],'related'=>'overnight-camel-safari','question'=>'Can I return to the city the same evening?','answer'=>'Yes. This is the published evening-return journey; confirm your return time before arranging onward travel.'],
  'overnight-camel-safari'=>['fit'=>'An open-air night with an afternoon departure.','stages'=>[
   ['Day 1 · Depart','Travel by jeep, then meet your guide and camel.'],
   ['Day 1 · Dunes and dinner','Enjoy sunset and a campfire meal. Settle down on a cot outdoors.'],
   ['Day 2 · Sunrise and return','Have breakfast, ride again and return by jeep.']
  ],'related'=>'full-day-overnight-safari','question'=>'Is the overnight stay in a tent?','answer'=>'The published itinerary describes sleeping outdoors on cots with bedding, not a tented resort. Ask about weather arrangements and alternatives.'],
  'full-day-overnight-safari'=>['fit'=>'More time riding and resting in the desert before a night outside.','stages'=>[
   ['Day 1 · Morning','Head out early for your first ride.'],
   ['Day 1 · Midday','Break for lunch and shade before continuing.'],
   ['Day 1 · Evening','Stop at the dunes for sunset, dinner and open-air sleep.'],
   ['Day 2 · Morning','After breakfast, ride again before returning to town.']
  ],'related'=>'2-day-camel-safari','question'=>'How is this different from the half-day overnight trip?','answer'=>'It starts earlier, includes a midday break and gives you additional daytime riding. Both published journeys spend one night outside.'],
  '2-day-camel-safari'=>['fit'=>'Two days exploring with one night in the desert.','stages'=>[
   ['Day 1 · Morning and afternoon','Ride, take a lunch break and continue towards the dunes.'],
   ['Day 1 · Evening','Dinner and a night beneath the open sky.'],
   ['Day 2 · Explore','Continue after breakfast; village stops may be arranged.'],
   ['Day 2 · Return','Break for lunch, ride again and return by jeep in the evening.']
  ],'related'=>'full-day-overnight-safari','question'=>'How many nights does the two-day trip include?','answer'=>'One night. It returns the following evening, so leave time before your next departure.'],
  'private-desert-safari'=>['fit'=>'Travellers who want to discuss the route, pace or timing with their own group.','stages'=>[
   ['Share your plans','Tell us how much time you have and what matters to you.'],
   ['Agree the route','Discuss riding, meals, transport and overnight preferences.'],
   ['Confirm the arrangements','Agree availability, inclusions and cost directly before travelling.']
  ],'related'=>'sunset-camel-safari','question'=>'Can we tailor a private safari?','answer'=>'Yes, the operator offers flexible private journeys. Exact arrangements are agreed directly.']
 ];
}
function stayPlanning(): array {
 return [
  ['01','Arrive and settle in','Leave time for the city before setting out into the desert. Share your arrival plans with the team.','/getting-here/','Arrival information'],
  ['02','Make the city your base','Explore Jaisalmer at your own pace or discuss a locally arranged sightseeing trip.','/tours/cultural-sightseeing/','Discover the city'],
  ['03','Return from the dunes','Coordinate your accommodation dates with your safari and onward travel.','/packages/','Stay & safari']
 ];
}
