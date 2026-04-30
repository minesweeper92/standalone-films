<?php
/**
 * Single film template.
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<article class="sf-film">
		<header class="sf-film-hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="sf-film-hero__media">
					<?php the_post_thumbnail( 'full' ); ?>
				</div>
			<?php endif; ?>
			<div class="sf-container sf-film-hero__inner">
				<?php
				$cats = get_the_terms( get_the_ID(), 'film_category' );
				if ( $cats && ! is_wp_error( $cats ) ) :
					echo '<p class="sf-eyebrow">' . esc_html( $cats[0]->name ) . '</p>';
				endif;
				?>
				<h1 class="sf-film-hero__title"><?php the_title(); ?></h1>
				<?php if ( get_the_excerpt() ) : ?>
					<p class="sf-film-hero__excerpt"><?php the_excerpt(); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<section class="sf-section sf-section--narrow">
			<div class="sf-container sf-prose">
				<?php the_content(); ?>
			</div>
		</section>
	</article>
<?php endwhile; ?>

<section class="sf-section sf-section--cta">
	<div class="sf-container">
		<a class="sf-link-arrow" href="<?php echo esc_url( home_url( '/films/' ) ); ?>">&larr; Back to all films</a>
	</div>
</section>

<?php get_footer(); ?>
