<?php
/**
 * Archive: Films.
 */
get_header(); ?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow">The slate</p>
		<h1 class="sf-page-title sf-page-title--xl">Films</h1>
	</div>
</section>

<section class="sf-section">
	<div class="sf-container">
		<?php if ( have_posts() ) : ?>
			<div class="sf-films-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<a class="sf-film-card" href="<?php the_permalink(); ?>">
						<div class="sf-film-card__media">
							<?php if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'sf-still' );
							} else { ?>
								<div class="sf-film-card__placeholder" aria-hidden="true"></div>
							<?php } ?>
						</div>
						<div class="sf-film-card__meta">
							<?php
							$cats = get_the_terms( get_the_ID(), 'film_category' );
							if ( $cats && ! is_wp_error( $cats ) ) :
								echo '<span class="sf-film-card__cat">' . esc_html( $cats[0]->name ) . '</span>';
							endif;
							?>
							<h2 class="sf-film-card__title"><?php the_title(); ?></h2>
						</div>
					</a>
				<?php endwhile; ?>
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
