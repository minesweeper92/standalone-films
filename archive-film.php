<?php
/**
 * Archive: Films.
 */
get_header(); ?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow" data-sf-fade>The slate</p>
		<h1 class="sf-page-title sf-page-title--xl" data-sf-words>Films.</h1>
	</div>
</section>

<section class="sf-section">
	<div class="sf-container">
		<?php if ( have_posts() ) : ?>
			<div class="sf-films-grid">
				<?php while ( have_posts() ) : the_post();
					sf_render_film_card();
				endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="sf-empty">
				<h2>The slate is being built.</h2>
				<p>No films yet — but they're coming.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
