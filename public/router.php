<?php
declare(strict_types=1);
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
if(in_array($path,['/assets/brand-mark.svg','/assets/css/staff.css','/assets/css/base.css','/assets/css/marketing.css','/assets/css/booking.css','/assets/css/responsive.css','/assets/js/site.js','/assets/fonts/dm-sans.woff2','/assets/fonts/instrument-serif.woff2','/assets/fonts/instrument-serif-italic.woff2'],true))return false;
if(is_string($path)&&preg_match('~^/assets/images/[a-z0-9-]+(?:/[a-z0-9-]+)*/[a-z0-9-]+\.(?:webp|avif|jpe?g)$~D',$path)&&is_file(__DIR__.$path))return false;
require __DIR__.'/index.php';
