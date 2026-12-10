<?php
declare(strict_types=1);
function crossSell(bool $stay=false): void { ?><section class="wrap section"><div class="cross"><div><?php kicker('Two worlds, one journey'); ?><h2><?= $stay?'Make time for the desert.':'A city stay, a desert night.' ?></h2><p>Coordinate your accommodation and safari dates with one direct enquiry.</p></div><?php linkTo(urlEnquiry('combined'),'Plan a combined journey','button'); ?></div></section><?php }
