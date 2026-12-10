<?php
declare(strict_types=1);
check(safariRecommendation(['time'=>'afternoon','preference'=>'sunset'])['matches']===['sunset-camel-safari'],'Sunset recommendation');
check(safariRecommendation(['time'=>'night','preference'=>'stars'])['matches']===['overnight-camel-safari'],'Half-day overnight recommendation');
check(safariRecommendation(['time'=>'full-day','preference'=>'longer'])['matches']===['full-day-overnight-safari'],'Full-day recommendation');
check(safariRecommendation(['time'=>'two-days','preference'=>'stars'])['matches']===['2-day-camel-safari'],'Two-day recommendation');
check(safariRecommendation(['time'=>'afternoon','preference'=>'stars'])['matches']===[],'Conflicting preferences do not recommend incompatible safari');
check(safariRecommendation(['privacy'=>'private'])['matches']===['private-desert-safari'],'Private consultation path');
check(safariRecommendation(['group'=>'family'])['consult'],'Family suitability confirmation');
check(safariPreferences(['time'=>['bad'],'privacy'=>'<script>'])['time']==='any','Malformed preference safely defaults');
$link=recommendationEnquiry('overnight-camel-safari',['group'=>'family','start'=>'2099-01-02','guests'=>'3'],'combined');
check(str_contains($link,'mode=combined')&&str_contains($link,'safari_date=2099-01-02')&&!str_contains($link,'start=')&&str_contains($link,'guests=3')&&str_contains($link,'experience=overnight-camel-safari'),'Preserve product, date and guests in combined enquiry');
check(tripContext(['start'=>'not-a-date','end'=>'2099-01-01','guests'=>'31'])===[],'Invalid trip context rejected');
$fixture=['approved'=>false,'name'=>'Private QA fixture','description'=>'Fixture only, never published.','beds'=>'Fixture beds','bathroom'=>'Fixture bath','check_in'=>'Fixture check-in','check_out'=>'Fixture check-out','policies'=>'Fixture policy','occupancy'=>2,'amenities'=>['Fixture amenity'],'size'=>'Fixture size','seasonal_pricing'=>'Fixture pricing'];
check(validateRoom('fixture',$fixture)===null,'Unapproved rooms rejected');
$fixture['approved']=true;
check(validateRoom('fixture',$fixture)!==null,'Complete approved room schema accepted');
check(validateRoom('../fixture',$fixture)===null,'Unsafe room slug rejected');
check(validateRoom('fixture',array_replace($fixture,['occupancy'=>0]))===null,'Invalid occupancy rejected');
check(validateRoom('fixture',array_replace($fixture,['description'=>chr(255)]))===null,'Reject malformed UTF-8 room content');
ob_start();roomCard('fixture',$fixture);$card=ob_get_clean();check(str_contains($card,'room-visual')&&str_contains($card,'Private QA fixture'),'Room card supports validated fixture');
check(!isset(routes()['/stay/fixture/']),'Test fixture cannot become a public route');
ob_start();roomCatalogue();$stay=ob_get_clean();check(!str_contains($stay,'Private QA fixture'),'No fixture published');
ob_start();decisionFinder(['find'=>'1','time'=>'night','preference'=>'stars']);$result=ob_get_clean();check(str_contains($result,'Half-day overnight camel safari'),'Server-side recommendation without JS');

ob_start();safariComparison();$comparison=ob_get_clean();check(substr_count($comparison,'<tr>')===6&&str_contains($comparison,'comparison-mobile')&&substr_count($comparison,'<article>')===5,'Five shared facts in desktop table and mobile disclosure comparison');
