<?php
declare(strict_types=1);
function layoutStart(string $title,string $description,string $path,string $theme='nomad'): void { $nav=['/safaris/'=>'Safaris','/stay/'=>'Stay','/tours/'=>'Tours','/packages/'=>'Stay & safari','/guide/'=>'Field guide']; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><meta name="description" content="<?= e($description) ?>"><title><?= e($title) ?> | Wanderlust Jaisalmer</title><link rel="icon" type="image/svg+xml" href="/assets/brand-mark.svg"><link rel="stylesheet" href="/assets/css/base.css"><link rel="stylesheet" href="/assets/css/marketing.css"><link rel="stylesheet" href="/assets/css/booking.css"><link rel="stylesheet" href="/assets/css/responsive.css"><script src="/assets/js/site.js" defer></script></head><body class="<?= e('theme-'.$theme) ?>"><a class="skip" href="#main">Skip to content</a><header class="masthead"><div class="wrap masthead-inner"><a href="/" class="brand" aria-label="Wanderlust home">wanderlust<span>.</span><small>DESERT JOURNEYS · JAISALMER</small></a><nav aria-label="Main navigation"><?php foreach($nav as $href=>$label): ?><a href="<?= e($href) ?>"<?= $path===$href?' aria-current="page"':(str_starts_with($path,$href)?' aria-current="location"':'') ?>><?= e($label) ?></a><?php endforeach; ?></nav><?php linkTo('/enquiry/','Plan your trip','button nav-cta'); ?></div></header><main id="main">
<?php }
function layoutEnd(): void { ?>
</main><footer><div class="wrap footer-grid"><div><a class="brand" href="/">wanderlust<span>.</span></a><p>Desert safaris &amp; stays<br>Jaisalmer · Rajasthan · India</p></div><nav aria-label="Footer"><?php foreach(footerLinks() as $href=>$label)linkTo($href,$label); ?></nav><div><p>Artist Colony, near Sunset Point<br>Jaisalmer, Rajasthan 345001</p><?php linkTo('tel:'.CONTACT_PHONE,CONTACT_PHONE_DISPLAY); ?><br><?php linkTo('mailto:'.CONTACT_EMAIL,CONTACT_EMAIL); ?></div></div></footer></body></html>
<?php }

function renderPage(array $route,string $path,array $context=[]): void {
 layoutStart($route['title'],$route['description'],$path);
 require dirname(__DIR__,2).'/views/pages/'.$route['view'].'.php';
 layoutEnd();
}
