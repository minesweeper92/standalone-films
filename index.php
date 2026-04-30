<?php
/**
 * Generic fallback template.
 */
get_header(); ?>

<section class="sf-section sf-section--narrow">
	<div class="sf-container">
		<?php if ( have_posts() ) : ?>
			<header class="sf-page-header">
				<h1 class="sf-page-title"><?php single_post_title(); ?></h1>
			</header>
			<div class="sf-post-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'sf-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="sf-post-card__media" href="<?php the_permalink(); ?>">
								<?php the_post_thumbnail( 'sf-still-sm' ); ?>
							</a>
						<?php endif; ?>
						<h2 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing here yet.', 'standalone-films' ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
