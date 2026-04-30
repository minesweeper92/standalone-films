<?php
/**
 * Taxonomy archive: film_category.
 */
get_header();
$term = get_queried_object();
?>

<section class="sf-section sf-section--hero-page">
	<div class="sf-container">
		<p class="sf-eyebrow">Films · Category</p>
		<h1 class="sf-page-title sf-page-title--xl"><?php echo esc_html( $term->name ); ?></h1>
		<?php if ( $term->description ) : ?>
			<p class="sf-page-lede"><?php echo esc_html( $term->description ); ?></p>
		<?php endif; ?>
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
							<h2 class="sf-film-card__title"><?php the_title(); ?></h2>
						</div>
					</a>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<div class="sf-empty">
				<p>Nothing in this category yet.</p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
