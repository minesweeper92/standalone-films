<?php
/**
 * Template Name: Contact
 */
get_header(); ?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade><span class="sf-eyebrow__bullet"></span> Get in touch</p>
		<h1 class="sf-page-title sf-page-title--xl" data-sf-words>Tell us a story.</h1>
		<p class="sf-page-lede" data-sf-fade>Pitches, partnerships, press, careers — we read every message that comes in.</p>
	</div>
</section>

<section class="sf-section">
	<div class="sf-container sf-contact">
		<div class="sf-contact__info">
			<div class="sf-contact__block" data-sf-fade>
				<p class="sf-eyebrow">General &amp; pitches</p>
				<a href="mailto:hello@standalonefilms.com">hello@standalonefilms.com</a>
			</div>
			<div class="sf-contact__block" data-sf-fade>
				<p class="sf-eyebrow">Press</p>
				<a href="mailto:press@standalonefilms.com">press@standalonefilms.com</a>
			</div>
			<div class="sf-contact__block" data-sf-fade>
				<p class="sf-eyebrow">Follow</p>
				<ul class="sf-contact__social">
					<li><a href="#">Instagram</a></li>
					<li><a href="#">YouTube</a></li>
					<li><a href="#">Vimeo</a></li>
					<li><a href="#">LinkedIn</a></li>
				</ul>
			</div>
		</div>

		<form class="sf-contact__form" method="post" action="" data-sf-fade>
			<div class="sf-form-row">
				<label for="sf-name">Name</label>
				<input type="text" id="sf-name" name="sf_name" required>
			</div>
			<div class="sf-form-row">
				<label for="sf-email">Email</label>
				<input type="email" id="sf-email" name="sf_email" required>
			</div>
			<div class="sf-form-row">
				<label for="sf-subject">Subject</label>
				<select id="sf-subject" name="sf_subject">
					<option>General inquiry</option>
					<option>Pitch / project submission</option>
					<option>Partnership</option>
					<option>Press</option>
					<option>Careers</option>
				</select>
			</div>
			<div class="sf-form-row">
				<label for="sf-message">Message</label>
				<textarea id="sf-message" name="sf_message" rows="6" required></textarea>
			</div>
			<button type="submit" class="sf-btn sf-btn--primary sf-btn--lg">
				<span>Send message</span>
				<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
			</button>
			<p class="sf-form-note">Form submissions go to your inbox once we wire up an SMTP plugin (e.g. Fluent Forms) on the live site.</p>
		</form>
	</div>
</section>

<?php get_footer(); ?>
