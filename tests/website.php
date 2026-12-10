<?php
declare(strict_types=1);
$oldOrigin=getenv('WANDERLUST_CANONICAL_ORIGIN');$oldIndex=getenv('WANDERLUST_ENABLE_INDEXING');
try {
 putenv('WANDERLUST_CANONICAL_ORIGIN');putenv('WANDERLUST_ENABLE_INDEXING');
 check(!indexingEnabled()&&pageRobots('/')==='noindex,nofollow'&&sitemapXml()===''&&str_contains(robotsText(),'Disallow: /'),'Preview is closed to indexing by default');
 putenv('WANDERLUST_ENABLE_INDEXING=1');
 check(!indexingEnabled(),'Indexing requires explicit canonical origin');
 foreach(['http://example.com','https://example.com/path','https://user@example.com','https://bad-.example.com','https://example.com:443'] as $bad){
  putenv('WANDERLUST_CANONICAL_ORIGIN='.$bad);check(!indexingEnabled(),'Reject invalid origin '.$bad);
 }
 putenv('WANDERLUST_CANONICAL_ORIGIN=https://wanderlust.example');
 check(indexingEnabled()&&pageRobots('/safaris/')==='index,follow','Explicit launch opt-in');
 check(canonicalPage('/safaris/')==='https://wanderlust.example/safaris/','Canonical URL from configured origin');
 foreach(['/staff/','/privacy/','/cancellation-refund-policy/','/enquiry/','/not-found/'] as $path)check(pageRobots($path)==='noindex,nofollow'&&canonicalPage($path)===null&&!str_contains(sitemapXml(),'https://wanderlust.example'.$path),'Exclude private or non-indexable path '.$path);
 check(substr_count(sitemapXml(),'<loc>')===23+count(approvedRooms())&&str_contains(robotsText(),'Sitemap: https://wanderlust.example/sitemap.xml'),'Sitemap includes only intended public routes');
 putenv('WANDERLUST_ENABLE_INDEXING=0');check(!indexingEnabled()&&sitemapXml()==='','Disable indexing without deleting origin');
}finally{
 putenv($oldOrigin===false?'WANDERLUST_CANONICAL_ORIGIN':'WANDERLUST_CANONICAL_ORIGIN='.$oldOrigin);
 putenv($oldIndex===false?'WANDERLUST_ENABLE_INDEXING':'WANDERLUST_ENABLE_INDEXING='.$oldIndex);
}
check(photoAsset('__missing__')===null,'Missing photo is safe');
ob_start();editorialVisual('__missing__','desert');$visual=ob_get_clean();
check(str_contains($visual,'ILLUSTRATION')&&!str_contains($visual,'<img'),'Missing photo renders labelled original illustration');
ob_start();photoGallery(['__missing__'],'Gallery');check(ob_get_clean()==='','Empty gallery omitted');
$dir=sys_get_temp_dir().'/wl-photo-'.bin2hex(random_bytes(5));mkdir($dir,0700);mkdir($dir.'/test',0700);
try {
 file_put_contents($dir.'/test/fixture.jpg',base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wBDABQODxIPDRQSEBIXFRQYHjIhHhwcHj0sLiQySUBMS0dARkVQWnNiUFVtVkVGZIhlbXd7gYKBTmCNl4x9lnN+gXz/2wBDARUXFx4aHjshITt8U0ZTfHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHz/wAARCABkAKADASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAT/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFgEBAQEAAAAAAAAAAAAAAAAAAAQF/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8AjASNIAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAB//9k=',true));
 $entry=['alt'=>'Synthetic QA fixture','variants'=>[160=>'test/fixture.jpg']];
 $valid=validatePhotoEntry($entry,$dir);
 check($valid!==null&&$valid['width']===160&&$valid['height']===100,'Actual photo dimensions and MIME validated');
 foreach([['alt'=>'','variants'=>$entry['variants']],['alt'=>'test','variants'=>[320=>'test/fixture.jpg']],['alt'=>'test','variants'=>[160=>'../test/fixture.jpg']],['alt'=>'test','variants'=>[160=>'test/missing.jpg']]] as $bad)check(validatePhotoEntry($bad,$dir)===null,'Reject malformed photo entry');
 copy($dir.'/test/fixture.jpg',$dir.'/test/fixture.webp');
 check(validatePhotoEntry(['alt'=>'test','variants'=>[160=>'test/fixture.webp']],$dir)===null,'Reject mismatched image extension');
}finally{
 foreach(glob($dir.'/test/*') as $file)unlink($file);rmdir($dir.'/test');rmdir($dir);
}
ob_start();nomadTrips(true);$home=ob_get_clean();check(substr_count($home,'<article>')===3&&str_contains($home,'Explore all five safaris'),'Homepage curates three journeys');
ob_start();nomadTrips();$all=ob_get_clean();check(substr_count($all,'<article>')===5,'All five safaris remain on catalogue');

ob_start();panoramicHero();$panorama=ob_get_clean();check(str_contains($panorama,'panorama-visual')&&(!str_contains($panorama,'panorama-art')||str_contains($panorama,'Original landscape illustration')),'Panoramic hero uses approved asset or labelled illustration');

check(count(photographySlots())===54+4*count(approvedRooms()),'Complete photo slot inventory');
check(isset(photographySlots()['safaris/sunset-camel-safari/card'],photographySlots()['home/hero'],photographySlots()['about/03']),'Known presentation slots');
$fixture=['alt'=>'Private test image','variants'=>[160=>['url'=>'/assets/images/test/fixture.jpg','height'=>100]],'width'=>160,'height'=>100,'src'=>'/assets/images/test/fixture.jpg'];
ob_start();renderPhotoGallery([$fixture],'Test gallery');$gallery=ob_get_clean();check(str_contains($gallery,'data-gallery-dialog')&&str_contains($gallery,'href="/assets/images/test/fixture.jpg"')&&str_contains($gallery,'alt="Private test image"'),'Gallery has native link fallback and dialog enhancement');
