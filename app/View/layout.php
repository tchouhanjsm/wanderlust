<?php
declare(strict_types=1);
function layoutStart(string $title,string $description,string $path,string $theme='nomad'): void { $nav=mainNavigation(); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><?php pageMetadata($title,$description,$path);renderStructuredData($path); ?><link rel="icon" type="image/svg+xml" href="/assets/brand-mark.svg"><?php foreach(['base','marketing','booking','responsive','editorial'] as $css): ?><link rel="stylesheet" href="<?= e(assetUrl('/assets/css/'.$css.'.css')) ?>"><?php endforeach; ?><script src="<?= e(assetUrl('/assets/js/site.js')) ?>" defer></script></head><body class="<?= e('theme-'.$theme) ?>"><a class="skip" href="#main">Skip to content</a><header class="masthead"><div class="wrap masthead-inner"><a href="/" class="brand" aria-label="Wanderlust home">wanderlust<span>.</span><small>JAISALMER · RAJASTHAN</small></a><button type="button" class="nav-toggle" aria-controls="primary-nav" aria-expanded="false" hidden>Menu <span aria-hidden="true">+</span></button><nav id="primary-nav" aria-label="Main navigation"><?php foreach($nav as $href=>$label): ?><a href="<?= e($href) ?>"<?= $path===$href?' aria-current="page"':(str_starts_with($path,$href)?' aria-current="location"':'') ?>><?= e($label) ?></a><?php endforeach; ?></nav><?php linkTo('/enquiry/','Enquire','button nav-cta'); ?></div></header><main id="main" tabindex="-1"><?php if($path!=='/'&&isset(routes()[$path]))breadcrumbNav($path); ?>
<?php }
function layoutEnd(): void { ?>
</main><footer><div class="wrap footer-grid"><div><a class="brand" href="/">wanderlust<span>.</span></a><p>Desert safaris &amp; stays<br>Jaisalmer · Rajasthan · India</p></div><nav aria-label="Footer"><?php foreach(array_diff_key(footerLinks(),policyLinks()) as $href=>$label)linkTo($href,$label); ?></nav><div><p>Artist Colony, near Sunset Point<br>Jaisalmer, Rajasthan 345001</p><?php linkTo('tel:'.CONTACT_PHONE,CONTACT_PHONE_DISPLAY); ?><br><?php linkTo('mailto:'.CONTACT_EMAIL,CONTACT_EMAIL); ?></div></div><nav class="wrap footer-policy" aria-label="Policies"><?php foreach(policyLinks() as $href=>$label)linkTo($href,$label); ?></nav></footer></body></html>
<?php }

function renderPage(array $route,string $path,array $context=[]): void {
 layoutStart($route['title'],$route['description'],$path);
 require dirname(__DIR__,2).'/views/pages/'.$route['view'].'.php';
 layoutEnd();
}
