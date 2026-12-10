<?php
declare(strict_types=1);
if(!in_array($view,['login','unavailable','error','dashboard','calendar','new','booking'],true))throw new LogicException('Invalid staff view');
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Wanderlust | Staff workspace</title><link rel="stylesheet" href="/assets/css/staff.css"></head><body>
<header class="staff-header"><a class="wordmark" href="/staff/">wanderlust<span>.</span> <small>STAFF WORKSPACE</small></a><?php if(!in_array($view,['login','unavailable'],true)&&isset($_SESSION['auth'],$_SESSION['csrf'])): ?><nav aria-label="Staff navigation"><a href="/staff/">Requests</a><a href="/staff/calendar/">Calendar</a><a href="/staff/new/">New request</a><form method="post" action="/staff/logout/"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><button class="secondary" type="submit">Sign out</button></form></nav><?php endif; ?></header>
<main class="staff-main"><?php require __DIR__.'/'.$view.'.php'; ?></main><footer>Wanderlust · Private booking workspace · India Standard Time for travel dates</footer></body></html>
