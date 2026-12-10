<?php
declare(strict_types=1);
/** Deployment hostname is explicit and never inferred from Host headers. */
function canonicalOrigin(): ?string {
    $origin=getenv('WANDERLUST_CANONICAL_ORIGIN')?:'';
    if(!preg_match('~^https://[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?\.[a-z]{2,63}$~iD',$origin))return null;
    $host=substr($origin,8);if(!filter_var($host,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME))return null;
    return strtolower($origin);
}
function publicIndexablePath(string $path): bool {
    return isset(routes()[$path])&&!in_array($path,['/enquiry/','/privacy/','/cancellation-refund-policy/'],true);
}
function indexingEnabled(): bool {return getenv('WANDERLUST_ENABLE_INDEXING')==='1'&&canonicalOrigin()!==null;}
function pageRobots(string $path): string {return indexingEnabled()&&publicIndexablePath($path)?'index,follow':'noindex,nofollow';}
function canonicalPage(string $path): ?string {
    $origin=canonicalOrigin();return $origin&&publicIndexablePath($path)?$origin.$path:null;
}
function sitemapXml(): string {
    if(!indexingEnabled())return '';
    $xml="<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    foreach(array_keys(routes()) as $path)if(publicIndexablePath($path))$xml.='  <url><loc>'.htmlspecialchars(canonicalPage($path),ENT_XML1|ENT_QUOTES,'UTF-8')."</loc></url>\n";
    return $xml."</urlset>\n";
}
function robotsText(): string {
    if(!indexingEnabled())return "User-agent: *\nDisallow: /\n";
    return "User-agent: *\nDisallow: /staff/\nSitemap: ".canonicalOrigin()."/sitemap.xml\n";
}
function pageMetadata(string $title,string $description,string $path): void {
    $canonical=canonicalPage($path);$full=$title.' | Wanderlust Jaisalmer';?>
<meta name="robots" content="<?= e(pageRobots($path)) ?>">
<meta name="description" content="<?= e($description) ?>">
<title><?= e($full) ?></title>
<?php if($canonical): ?><link rel="canonical" href="<?= e($canonical) ?>"><meta property="og:url" content="<?= e($canonical) ?>"><?php endif; ?>
<meta property="og:type" content="website"><meta property="og:site_name" content="Wanderlust Jaisalmer"><meta property="og:title" content="<?= e($full) ?>"><meta property="og:description" content="<?= e($description) ?>">
<?php if($canonical&&($photo=photoAsset('brand/social'))): ?><meta property="og:image" content="<?= e(canonicalOrigin().$photo['src']) ?>"><meta property="og:image:alt" content="<?= e($photo['alt']) ?>"><?php endif; ?>
<?php
}

/** Visible, verified facts only; no ratings, lodging inventory or offers. */
function structuredPageData(string $path): array {
 if(!indexingEnabled()||!publicIndexablePath($path))return [];
 $origin=canonicalOrigin();$all=routes();$graph=[];
 if($path==='/'){
  $graph[]=['@type'=>'Organization','@id'=>$origin.'/#organization','name'=>'Wanderlust Camel Safari','url'=>$origin.'/','email'=>CONTACT_EMAIL,'telephone'=>CONTACT_PHONE,'address'=>['@type'=>'PostalAddress','streetAddress'=>'Artist Colony, near Sunset Point','addressLocality'=>'Jaisalmer','addressRegion'=>'Rajasthan','postalCode'=>'345001','addressCountry'=>'IN']];
  $graph[]=['@type'=>'WebSite','@id'=>$origin.'/#website','name'=>'Wanderlust Jaisalmer','url'=>$origin.'/','publisher'=>['@id'=>$origin.'/#organization'],'inLanguage'=>'en'];
 }else{
  $items=[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>$origin.'/']];
  $parts=explode('/',trim($path,'/'));$parent='/'.$parts[0].'/';
  if($parent!==$path&&isset($all[$parent]))$items[]=['@type'=>'ListItem','position'=>count($items)+1,'name'=>$all[$parent]['title'],'item'=>$origin.$parent];
  $items[]=['@type'=>'ListItem','position'=>count($items)+1,'name'=>$all[$path]['title'],'item'=>$origin.$path];
  $graph[]=['@type'=>'BreadcrumbList','itemListElement'=>$items];
 }
 return ['@context'=>'https://schema.org','@graph'=>$graph];
}
function renderStructuredData(string $path): void {
 $data=structuredPageData($path);
 if($data)echo '<script type="application/ld+json">'.json_encode($data,JSON_THROW_ON_ERROR|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_SLASHES).'</script>';
}
