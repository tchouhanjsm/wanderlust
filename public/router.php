<?php
declare(strict_types=1);
$path=parse_url($_SERVER['REQUEST_URI']??'/',PHP_URL_PATH);
if(in_array($path,['/assets/site.css','/assets/site.js','/robots.txt'],true))return false;
require __DIR__.'/index.php';
