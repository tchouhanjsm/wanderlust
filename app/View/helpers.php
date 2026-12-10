<?php
declare(strict_types=1);
function e(string $s): string {return htmlspecialchars($s,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function urlEnquiry(string $mode,string $experience='flexible'): string {return '/enquiry/?'.http_build_query(['mode'=>$mode,'experience'=>$experience]);}
function linkTo(string $href,string $text,string $class=''): void {echo '<a class="'.e($class).'" href="'.e($href).'">'.e($text).'</a>';}
function kicker(string $text): void {echo '<p class="kicker">'.e($text).'</p>';}
