<?php
declare(strict_types=1);
check(array_keys(safariExperience())===array_keys(catalogue()),'All five safaris have distinct journey content');
foreach(safariExperience() as $slug=>$item){
 check(count($item['stages'])>=3&&isset(catalogue()[$item['related']])&&$item['related']!==$slug,'Valid itinerary and alternative '.$slug);
 ob_start();experienceJourney($slug);$html=ob_get_clean();
 check(str_contains($html,'journey-timeline')&&str_contains($html,e($item['question'])),'Journey content rendered '.$slug);
}
foreach(stayPlanning() as $item)check(isset(routes()[$item[3]]),'Stay planning link registered');
foreach(guidePages() as $guide)foreach($guide['related']??[] as $path=>$label)check(isset(routes()[$path]),'Guide related link registered '.$path);
check(count(guidePages())===4,'Four practical field guides');
check(publicRedirect('/safaris','','GET')==='/safaris/','Normalize known public URL');
check(publicRedirect('/enquiry','mode=stay','HEAD')==='/enquiry/?mode=stay','Preserve public query');
check(publicRedirect('/index.php','','GET')==='/','Legacy entry point');
foreach([['/enquiry','','POST'],['/staff','','GET'],['//evil.example','','GET'],['/unknown.php','','GET'],['/safaris/', '', 'GET'],['/safaris',"bad\r\nLocation: https://evil.example",'GET']] as [$path,$query,$method])check(publicRedirect($path,$query,$method)===null,'Reject unsafe or unnecessary redirect');
$oldOrigin=getenv('WANDERLUST_CANONICAL_ORIGIN');$oldIndex=getenv('WANDERLUST_ENABLE_INDEXING');
try{
 putenv('WANDERLUST_CANONICAL_ORIGIN=https://wanderlust.example');putenv('WANDERLUST_ENABLE_INDEXING=0');
 check(structuredPageData('/')===[],'No structured data in preview');
 putenv('WANDERLUST_ENABLE_INDEXING=1');$home=structuredPageData('/');
 check($home['@graph'][0]['telephone']===CONTACT_PHONE&&$home['@graph'][1]['@type']==='WebSite','Verified organization identity');
 $detail=structuredPageData('/safaris/overnight-camel-safari/');
 check(count($detail['@graph'][0]['itemListElement'])===3,'Nested page structured breadcrumbs');
 foreach(['/staff/','/enquiry/','/privacy/','/unknown/'] as $path)check(structuredPageData($path)===[],'Exclude non-indexable schema '.$path);
}finally{
 putenv($oldOrigin===false?'WANDERLUST_CANONICAL_ORIGIN':'WANDERLUST_CANONICAL_ORIGIN='.$oldOrigin);
 putenv($oldIndex===false?'WANDERLUST_ENABLE_INDEXING':'WANDERLUST_ENABLE_INDEXING='.$oldIndex);
}
