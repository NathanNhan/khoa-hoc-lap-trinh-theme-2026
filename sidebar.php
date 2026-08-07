<?php

/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Willies
 */

?>


<aside class="sidebar default-sidebar">

	<!-- Categories -->
	<div class="sidebar-widget categories">
		<div class="sidebar-title">
			<h2>Category Properties</h2>
		</div>
		<ul class="cat-list">
			<?php
			$blog_categories = get_categories(
				array(
					'orderby' => 'name',
					'order'   => 'ASC',
				)
			);

			if ( ! empty( $blog_categories ) ) :
				foreach ( $blog_categories as $category ) :
					printf(
						'<li><a href="%1$s">%2$s <span>%3$s</span></a></li>',
						esc_url( get_category_link( $category->term_id ) ),
						esc_html( $category->name ),
						esc_html( $category->count )
					);
				endforeach;
			else :
				printf( '<li>%s</li>', esc_html__( 'No categories found.', 'willies' ) );
			endif;
			?>
		</ul>
	</div>

</aside>