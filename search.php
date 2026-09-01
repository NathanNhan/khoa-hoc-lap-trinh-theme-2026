<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Willies
 */

get_header();
global $wp_query;
?>

	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<section class="page-title" style="background-image:url(images/background/16.jpg);">
				<div class="auto-container">
					<div class="inner-container clearfix">
						<h1><?php printf( esc_html__( 'Search Results for: %s', 'willies' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
						<ul class="bread-crumb clearfix">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
						</ul>
					</div>
				</div>
    		</section>

            <section class="blog-section">
        		<div class="auto-container">
					<div class="row">
			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/**
				 * Run the loop for the search to output the results.
				 * If you want to overload this in a child theme then include a file
				 * called content-search.php and that will be used instead.
				 */
				get_template_part( 'template-parts/content', 'search' );

			endwhile;
			?>
					</div>
				</div>
			</div>
			<?php

			$paged = max( 1, get_query_var( 'paged' ) );
			if ( $wp_query->max_num_pages > 1 ) :
				?>
				<div class="styled-pagination">
					<ul class="clearfix">
						<?php
						$pagination_links = paginate_links(
							array(
								'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
								'format'    => '?paged=%#%',
								'current'   => $paged,
								'total'     => $wp_query->max_num_pages,
								'prev_text' => '<span>Prev</span>',
								'next_text' => '<span>Next</span>',
								'type'      => 'array',
							)
						);

						if ( $pagination_links ) {
							foreach ( $pagination_links as $link ) {
								$classes = '';
								if ( strpos( $link, 'current' ) !== false ) {
									$classes .= 'active ';
								}
								if ( strpos( $link, 'prev' ) !== false ) {
									$classes .= 'prev ';
								}
								if ( strpos( $link, 'next' ) !== false ) {
									$classes .= 'next ';
								}

								echo '<li class="' . esc_attr( trim( $classes ) ) . '">';
								echo wp_kses_post( $link );
								echo '</li>';
							}
						}
						?>
					</ul>
				</div>
				<?php
			endif;

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>
		

	</main><!-- #main -->

<?php

get_footer();
