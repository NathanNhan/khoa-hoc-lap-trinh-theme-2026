<?php

/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Willies
 */

get_header();
?>

<main id="primary" class="site-main">
	<!--Page Title-->
	<section class="page-title" style="background-image:url(images/background/16.jpg);">
		<div class="auto-container">
			<div class="inner-container clearfix">
				<h1><?php the_title(); ?></h1>
				<ul class="bread-crumb clearfix">
					<li><a href="<?php echo esc_url( home_url() ); ?>">Home</a></li>
					<li><?php the_title(); ?></li>
				</ul>
			</div>
		</div>
	</section>
	<!--End Page Title-->

	<!-- Sidebar Page Container -->
	<div class="sidebar-page-container left-sidebar">
		<div class="auto-container">
			<div class="row">

				<?php
				while (have_posts()) :
					the_post();

				get_template_part('template-parts/content', get_post_type());



				// If comments are open or we have at least one comment, load up the comment template.
				// if ( comments_open() || get_comments_number() ) :
				// 	comments_template();
				// endif;

				endwhile; // End of the loop.
				?>
				<?php get_sidebar(); ?>
			</div>
		</div>
	</div>
</main><!-- #main -->

<?php

get_footer();
