<?php
declare(strict_types=1);
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
if(in_array($path,['/assets/brand-mark.svg','/assets/css/staff.css','/assets/css/base.css','/assets/css/marketing.css','/assets/css/booking.css','/assets/css/responsive.css','/assets/js/site.js','/robots.txt'],true))return false;
require __DIR__.'/index.php';
