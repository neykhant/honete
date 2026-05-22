
<?php get_header(); ?>

	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			// the_content();


			?>
			<?php get_template_part( 'template-parts/content', 'jewelry' ); ?>
		<?php endwhile; ?>

	<?php endif; ?>

<?php
get_footer();
