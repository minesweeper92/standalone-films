<?php
/**
 * Template Name: About
 */
get_header(); ?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade><span class="sf-eyebrow__bullet"></span> About the studio</p>
		<h1 class="sf-page-title sf-page-title--xl" data-sf-words>A studio for stories that don't need permission.</h1>
	</div>
</section>

<section class="sf-section sf-section--two-col">
	<div class="sf-container sf-two-col">
		<div class="sf-two-col__main sf-prose">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post();
				if ( get_the_content() ) {
					the_content();
				} else { ?>
					<p class="sf-lede" data-sf-fade>Standalone Films is an independent production studio building a home for original storytelling — across reels, short films, episodic series, and feature films.</p>

					<h2 data-sf-fade>Our belief</h2>
					<p data-sf-fade>The best stories often start as the ones nobody else would back. We exist to develop, produce, and protect those stories — from the first treatment to the final cut, and into the hands of the audiences who need them.</p>

					<h2 data-sf-fade>How we work</h2>
					<p data-sf-fade>We're builders. We treat every project — whether a sixty-second reel or a feature film — with the same craft, the same care, and the same conviction. We collaborate with directors, writers, performers, and craftspeople who bring a point of view and the rigor to back it up.</p>

					<h2 data-sf-fade>Where we're headed</h2>
					<p data-sf-fade>Today we're a studio. The ambition is bigger: a media company that produces, owns, and distributes its own catalogue — with the discipline of an independent and the reach of a network. Every short, every reel, every season is a step toward that.</p>
				<?php }
			endwhile; endif; ?>
		</div>

		<aside class="sf-two-col__aside">
			<div class="sf-stat-block" data-sf-fade>
				<p class="sf-stat-block__num">01</p>
				<p class="sf-stat-block__label">Studio. Independent. Owner-operated.</p>
			</div>
			<div class="sf-stat-block" data-sf-fade>
				<p class="sf-stat-block__num">04</p>
				<p class="sf-stat-block__label">Formats: Reels, Shorts, Series, Features.</p>
			</div>
			<div class="sf-stat-block" data-sf-fade>
				<p class="sf-stat-block__num">∞</p>
				<p class="sf-stat-block__label">Stories worth telling.</p>
			</div>
		</aside>
	</div>
</section>

<section class="sf-marquee" aria-hidden="true">
	<div class="sf-marquee__track">
		<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span class="sf-marquee--accent">Built for the long take</span><span class="sf-marquee__star">✦</span>
			<span>Independent. Patient. Cinematic.</span><span class="sf-marquee__star">✦</span>
			<span class="sf-marquee--accent">Built for the long take</span><span class="sf-marquee__star">✦</span>
			<span>Independent. Patient. Cinematic.</span><span class="sf-marquee__star">✦</span>
		<?php endfor; ?>
	</div>
</section>

<section class="sf-section sf-section--cta">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade><span class="sf-eyebrow__bullet"></span> Collaborate</p>
		<h2 class="sf-cta__title" data-sf-words>Want to build something with us?</h2>
		<a class="sf-btn sf-btn--inverse sf-btn--lg" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" data-sf-fade>
			<span>Get in touch</span>
			<svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.5"/></svg>
		</a>
	</div>
</section>

<?php get_footer(); ?>
