<?php get_header(); ?>
<section class="wrap page-hero stack-24">
	<?php while ( have_posts() ) : the_post(); ?>
		<h1 class="h1"><?php the_title(); ?></h1>
		<div class="legal"><?php the_content(); ?></div>
	<?php endwhile; ?>
</section>
<?php get_footer(); ?>
