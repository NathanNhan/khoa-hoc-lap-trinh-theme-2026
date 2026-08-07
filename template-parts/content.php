<?php

/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Willies
 */

?>

<!--Content Side-->
<div class="content-side col-lg-8 col-md-12 col-sm-12">
	<div class="blog-detail">
		<div class="upper-box">
			<div class="image-box">
				<figure class="image">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'alt' => get_the_title() ) ); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/resource/blog-detail.jpg' ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
					<?php endif; ?>
				</figure>
			</div>
		</div>

		<div class="lower-content">
			<ul class="info">
				<li>by <span><?php the_author(); ?></span></li>
				<li><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></li>
				<li><?php comments_number( 'No Comments', '1 Comment', '% Comments' ); ?></li>
			</ul>
			<?php the_title( '<h2>', '</h2>' ); ?>
			<?php if ( has_excerpt() ) : ?>
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<div class="post-content">
				<?php the_content(); ?>
			</div>
		</div>

		<!-- Post Share Option -->
		<div class="post-share-options clearfix">
			<div class="pull-left clearfix">
				<span class="icon la la-tags"></span>
				<ul class="tags">
					<?php
					$category_list = get_the_category_list( ', ' );
					if ( $category_list ) :
						printf( '<li>%s</li>', $category_list );
					endif;

					$tag_list = get_the_tag_list( '', ', ' );
					if ( $tag_list ) :
						printf( '<li>%s</li>', $tag_list );
					endif;
					?>
				</ul>
			</div>
			<div class="pull-right clearfix">
				<ul class="social-icon clearfix">
					<li><a href="#"><i class="la la-facebook"></i></a></li>
					<li><a href="#"><i class="la la-twitter"></i></a></li>
					<li><a href="#"><i class="la la-google-plus"></i></a></li>
					<li><a href="#"><i class="la la-dribbble"></i></a></li>
					<li><a href="#"><i class="la la-pinterest"></i></a></li>
				</ul>
			</div>
		</div>

	</div>
</div>