<?php

/**
 * Template part for displaying results in archive posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Willies
 */

?>

<div class="news-block col-lg-4 col-md-6 col-sm-12">
	<div class="inner-box">
		<div class="image-box">
			<figure class="image">
				<a href="<?php the_permalink(); ?>">
					<?php if (has_post_thumbnail()) : ?>
						<?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
					<?php else : ?>
						<img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/resource/news-1.jpg'); ?>" alt="<?php the_title_attribute(); ?>">
					<?php endif; ?>
				</a>
			</figure>
		</div>
		<div class="lower-content">
			<ul class="info">
				<li>by <span><?php the_author(); ?></span></li>
				<li><?php echo esc_html(get_the_date('F j, Y')); ?></li>
			</ul>
			<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<p><?php echo esc_html(wp_trim_words(wp_strip_all_tags(get_the_excerpt()), 10, '...')); ?></p>
		</div>
	</div>
</div>