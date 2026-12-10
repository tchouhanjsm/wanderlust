<?php $v=$context['v']; ?>
<div class="page-head"><div><p class="eyebrow">Manual entry</p><h1>New booking request</h1><p>Record phone, email, WhatsApp or walk-in enquiries. Starts pending; no automated notifications.</p></div><a href="/staff/">Back to requests</a></div>
<?php if($context['errors']): ?><div class="alert" role="alert"><ul><?php foreach($context['errors'] as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" action="/staff/new/" class="panel entry-form"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>"><input type="hidden" name="nonce" value="<?= e($v['nonce']) ?>">
<label>Source<select name="source"><?php foreach(['phone','email','whatsapp','walk-in','other'] as $s): ?><option value="<?= e($s) ?>"<?= $s===$context['source']?' selected':'' ?>><?= e(ucfirst($s)) ?></option><?php endforeach; ?></select></label>
<label>Guest name<input name="name" required maxlength="120" value="<?= e($v['name']) ?>"></label>
<label>Email (or phone)<input type="email" name="email" value="<?= e($v['email']) ?>"></label><label>Phone (or email)<input name="phone" type="tel" value="<?= e($v['phone']) ?>"></label>
<label>Journey<select name="mode"><?php foreach(['safari'=>'Safari','stay'=>'Accommodation','combined'=>'Stay & safari','tour'=>'Tour'] as $k=>$label): ?><option value="<?= e($k) ?>"<?= $v['mode']===$k?' selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<label>Safari (if applicable)<select name="experience"><?php options($v['experience']); ?></select></label>
<label>Arrival / departure<input name="start" type="date" min="<?= today() ?>" required value="<?= e($v['start']) ?>"></label><label>Checkout (stay / combined)<input name="end" type="date" min="<?= today() ?>" value="<?= e($v['end']) ?>"></label>
<label>Guests<input name="guests" type="number" min="1" max="30" required value="<?= e($v['guests']) ?>"></label><label>Request notes<textarea name="notes" maxlength="1000" rows="4"><?= e($v['notes']) ?></textarea></label><button type="submit">Save request</button></form>
