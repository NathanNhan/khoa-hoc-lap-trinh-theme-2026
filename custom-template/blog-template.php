<?php /* Template Name: Blogs Archive Template */

get_header();
?>


<!--Page Title-->
    <section class="page-title" style="background-image:url(images/background/16.jpg);">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1><?php echo esc_html( get_the_title() ); ?></h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><?php echo esc_html( get_the_title() ); ?></li>
                </ul>
            </div>
        </div>
    </section>
    <!--End Page Title-->

    <!-- Blog Section -->
    <section class="blog-section">
        <div class="auto-container">
            <?php
            $paged = max( 1, get_query_var( 'paged' ) );
            if ( empty( $paged ) ) {
                $paged = max( 1, get_query_var( 'page' ) );
            }

            $blog_query = new WP_Query(
                array(
                    'post_type'           => 'post',
                    'post_status'         => 'publish',
                    'posts_per_page'      => 2,
                    'paged'               => $paged,
                    'orderby'             => 'date',
                    'order'               => 'DESC',
                )
            );
            ?>

            <?php if ( $blog_query->have_posts() ) : ?>
                <div class="row">
                    <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
                        <div class="news-block col-lg-4 col-md-6 col-sm-12">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if ( has_post_thumbnail() ) : ?>
                                                <?php the_post_thumbnail( 'large', array( 'alt' => get_the_title() ) ); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/resource/news-1.jpg' ); ?>" alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                        </a>
                                    </figure>
                                </div>
                                <div class="lower-content">
                                    <ul class="info">
                                        <li>by <span><?php the_author(); ?></span></li>
                                        <li><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></li>
                                    </ul>
                                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 10, '...' ) ); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>

                <?php if ( $blog_query->max_num_pages > 1 ) : ?>
                    <div class="styled-pagination">
                        <ul class="clearfix">
                            <?php
                            $pagination_links = paginate_links(
                                array(
                                    'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                                    'format'    => '?paged=%#%',
                                    'current'   => $paged,
                                    'total'     => $blog_query->max_num_pages,
                                    'prev_text' => '<span>Prev</span>',
                                    'next_text' => '<span>Next</span>',
                                    'type'      => 'array',
                                )
                            );
                            // echo "<pre>";
                            // print_r($pagination_links); // Debugging line to check the output of paginate_links
                            // echo "</pre>";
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
                <?php endif; ?>
            <?php else : ?>
                <div class="row">
                    <div class="col-12">
                        <p><?php esc_html_e( 'No posts found.', 'willies' ); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </div>
    </section>
    <!--End Blog Section -->


<?php get_footer(); ?>