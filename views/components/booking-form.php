<?php
declare(strict_types=1);
function enquiryForm(array $v,array $errors,?array $receipt): void { ?>
<section class="wrap section enquiry-grid">
<?php if($receipt): ?>
<div class="receipt" role="status"><?php kicker('Request received'); ?><h2>Thank you for reaching out.</h2><p>Your request has been saved. It is not a confirmed booking. Our team will review availability and contact you using the details provided.</p><p class="reference">Reference: <?= e($receipt['reference']) ?></p><?php linkTo('/','Back to Wanderlust','button'); ?></div>
<?php else: ?>
<form id="enquiry" method="post" action="/enquiry/" data-journey>
<input type="hidden" name="csrf" value="<?= e($v['csrf']) ?>"><input type="hidden" name="nonce" value="<?= e($v['nonce']) ?>"><div hidden aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<?php if($errors): ?><div class="error" role="alert"><strong>Please check your request.</strong><ul><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<label>Journey<select name="mode"><?php foreach(['safari'=>'Desert safari','stay'=>'Accommodation','combined'=>'Stay & safari','tour'=>'Cultural or sightseeing tour'] as $key=>$label): ?><option value="<?= $key ?>"<?= $v['mode']===$key?' selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></label>
<label data-experience>Experience<select name="experience"><?php options($v['experience']); ?></select></label>
<label>Arrival / departure date<input name="start" type="date" min="<?= today() ?>" value="<?= e($v['start']) ?>" required></label><label data-end>Checkout date<input name="end" type="date" min="<?= today() ?>" value="<?= e($v['end']) ?>"></label><label>Guests<input name="guests" type="number" min="1" max="30" step="1" value="<?= e($v['guests']) ?>" required></label>
<label>Your name<input name="name" autocomplete="name" maxlength="120" value="<?= e($v['name']) ?>" required></label><label>Email address<input type="email" name="email" autocomplete="email" maxlength="254" value="<?= e($v['email']) ?>" required></label><label>Phone with country code (optional)<input type="tel" name="phone" autocomplete="tel" maxlength="40" value="<?= e($v['phone']) ?>"></label><label>Anything we should know? (optional)<textarea name="notes" maxlength="1000" rows="4"><?= e($v['notes']) ?></textarea></label>
<p class="form-note">We use your details to respond to this booking request. No payment is collected; availability and rates are confirmed directly. <a href="/privacy/">How we use your details</a>.</p><button type="submit" class="button">Send booking request</button><noscript><p>Checkout is required for a stay or combined trip. Safari selection is relevant to safari and combined trips.</p></noscript></form>
<?php endif; ?>
<aside><h2>Travel, your way.</h2><p>Our team will review your request and get back to you. Nothing is reserved until we confirm the details with you.</p><?php linkTo('tel:'.CONTACT_PHONE,CONTACT_PHONE_DISPLAY,'textlink'); ?><br><?php linkTo('mailto:'.CONTACT_EMAIL,CONTACT_EMAIL,'textlink'); ?><?php $wa=getenv('WA_PUBLIC_CHAT_NUMBER')?:'';if(preg_match('/^[1-9][0-9]{7,14}$/D',$wa)){?><p><?php linkTo('https://wa.me/'.$wa,'Chat on WhatsApp','textlink'); ?></p><?php } ?></aside></section>
<?php }
