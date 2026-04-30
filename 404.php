<?php
/**
 * 404 template.
 */
get_header(); ?>

<section class="sf-section sf-section--narrow sf-section--center">
	<div class="sf-container">
		<p class="sf-eyebrow">404</p>
		<h1 class="sf-page-title sf-page-title--xl">This scene doesn't exist.</h1>
		<p class="sf-page-lede">The page you're looking for got left on the cutting room floor. Let's get you back to something that's still in the film.</p>
		<div class="sf-hero__actions">
			<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a>
			<a class="sf-btn sf-btn--ghost" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">Browse films</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
