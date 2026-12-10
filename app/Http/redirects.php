<?php
declare(strict_types=1);

/** Only explicitly reviewed legacy aliases; do not invent old WordPress URLs. */
function legacyRedirects(): array {return ['/index.php'=>'/','/blog'=>'/guide/','/blog/'=>'/guide/'];}

/** Resolve safe, local redirects for GET/HEAD only. Preserve query on known public routes. */
function publicRedirect(string $rawPath,string $query,string $method): ?string {
 if(!in_array($method,['GET','HEAD'],true)||!str_starts_with($rawPath,'/')||str_starts_with($rawPath,'//'))return null;
 if(preg_match('/[\x00-\x20\x7f\\\\]/',$rawPath)||preg_match('/[\x00-\x20\x7f]/',$query))return null;
 $target=legacyRedirects()[$rawPath]??null;
 if($target===null&&$rawPath!=='/'){
  $normal=rtrim($rawPath,'/').'/';
  if($normal!==$rawPath&&isset(routes()[$normal]))$target=$normal;
 }
 if($target===null||!isset(routes()[$target]))return null;
 return $target.($query!==''?'?'.$query:'');
}
