<?php
declare(strict_types=1);
function e(string $s): string {return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function urlEnquiry(string $mode,string $experience='flexible'): string {return '/enquiry/?'.http_build_query(['mode'=>$mode,'experience'=>$experience]);}
function linkTo(string $href,string $text,string $class=''): void {echo '<a class="'.e($class).'" href="'.e($href).'">'.e($text).'</a>';}
function kicker(string $text): void {echo '<p class="kicker">'.e($text).'</p>';}

function breadcrumbNav(string $path): void {
 $all=routes();if(!isset($all[$path])||$path==='/')return;
 $parts=explode('/',trim($path,'/'));$parent='/'.$parts[0].'/';
 ?><nav class="wrap breadcrumbs" aria-label="Breadcrumb"><ol><li><a href="/">Home</a></li><?php if($parent!==$path&&isset($all[$parent])): ?><li><?php linkTo($parent,$all[$parent]['title']); ?></li><?php endif; ?><li aria-current="page"><?= e($all[$path]['title']) ?></li></ol></nav><?php
}

/** Version first-party static assets without adding a build step. */
function assetUrl(string $path): string {
 static $versions=[];
 if(!preg_match('~^/assets/(?:css/[a-z-]+\.css|js/[a-z-]+\.js|fonts/[a-z-]+\.woff2|brand-mark\.svg)$~D',$path))throw new InvalidArgumentException('Invalid static asset path');
 if(!isset($versions[$path])){
  $file=dirname(__DIR__,2).'/public'.$path;
  if(!is_file($file))throw new RuntimeException('Static asset missing: '.$path);
  $versions[$path]=substr(hash_file('sha256',$file),0,12);
 }
 return $path.'?v='.$versions[$path];
}
