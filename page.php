<?php
/**
 * Default page template — used when a page doesn't have a more specific template.
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post(); ?>
	<section class="sf-section sf-section--narrow">
		<div class="sf-container">
			<header class="sf-page-header">
				<h1 class="sf-page-title"><?php the_title(); ?></h1>
			</header>
			<div class="sf-prose">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
<?php endwhile; ?>

<?php get_footer(); ?>
