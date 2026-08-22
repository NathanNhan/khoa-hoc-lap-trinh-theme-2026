<?php get_header(); ?>

<!--Page Title-->
    <section class="page-title" style="background-image:url(images/background/16.jpg);">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>Property List</h1>
                <ul class="bread-crumb clearfix">
                    <li><a href="<?= home_url(); ?>">Home</a></li>
                    <li>Property List</li>
                </ul>
            </div>
        </div>
    </section>
    <!--End Page Title-->

    <!-- Propery Modern View -->
    <section class="property-modern-view">
        <div class="auto-container">
            <?php
            $property_query = new WP_Query(array(
                'post_type'      => 'property',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ));

            if ($property_query->have_posts()) :
                $index = 1;
                while ($property_query->have_posts()) : $property_query->the_post();
                    $property_id = get_the_ID();
                    $property_title = get_the_title();
                    $property_location = get_field('property_location', $property_id);
                    $property_price = get_field('property_price', $property_id);
                    $property_description = get_field('property_description', $property_id);
                    $property_area = get_field('property_area', $property_id);
                    $property_bedrooms = get_field('property_bedrooms', $property_id);
                    $property_garage = get_field('property_garage', $property_id);
                    $property_bathroom = get_field('property_bathroom', $property_id);
                    $property_agent__profile = get_field('agent_profile', $property_id);
                    $property_status = get_field('property_status', $property_id);

                    $property_gallery = get_field('property_gallery', $property_id);
                    $property_image = '';

                    if (! empty($property_gallery) && is_array($property_gallery)) {
                        $first_image = reset($property_gallery);
                        if (is_array($first_image) && ! empty($first_image['url'])) {
                            $property_image = $first_image['url'];
                        }
                    }

                    if (empty($property_image)) {
                        $property_image = get_the_post_thumbnail_url($property_id, 'large');
                    }

                    if (empty($property_image)) {
                        $property_image = get_template_directory_uri() . '/images/resource/property-9.jpg';
                    }
                    ?>
                    <div class="property-block-four property-item <?= ($index % 2 == 0) ? "style-two" : ""; ?>" data-index="<?= esc_attr($index); ?>">
                        <div class="row">
                            <div class="image-column col-lg-6 col-md-12 col-sm-12">
                                <div class="inner-column">
                                    <figure class="image">
                                        <a href="<?php the_permalink(); ?>" class="lightbox-image" data-fancybox="properties">
                                            <img src="<?php echo esc_url($property_image); ?>" alt="<?php echo esc_attr($property_title); ?>">
                                        </a>
                                    </figure>
                                </div>
                            </div>

                            <div class="content-column col-lg-6 col-md-12 col-sm-12">
                                <div class="inner-column">
                                    <?php if(!empty($property_status) && !is_array($property_status)) : ?>
                                    <span class="status"><?= $property_status; ?></span>
                                    <?php else: ?>
                                    <span class="status"><?= $property_status[0]; ?></span>
                                    <?php endif; ?>
                                    <h3><a href="<?php the_permalink(); ?>"><?php echo esc_html($property_title); ?></a></h3>
                                    <div class="thumb">
                                        <?php if(!is_null($property_agent__profile)) : ?>
                                        <img src="<?= esc_url($property_agent__profile["url"]); ?>" alt="<?php echo esc_attr($property_title); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="price"><i class="la la-money"></i> <?php echo esc_html(! empty($property_price) ? $property_price : 'Price on request'); ?></div>
                                    <?php if (! empty($property_location)) : ?>
                                        <div class="location"><i class="la la-map-marker"></i> <?php echo esc_html($property_location); ?></div>
                                    <?php endif; ?>
                                    <?php if (! empty($property_description)) : ?>
                                        <div class="text"><?php echo esc_html(wp_trim_words($property_description, 28)); ?></div>
                                    <?php endif; ?>
                                    <ul class="property-info clearfix">
                                        <?php if (! empty($property_area)) : ?>
                                            <li><i class="flaticon-dimension"></i> <?php echo esc_html($property_area); ?></li>
                                        <?php endif; ?>
                                        <?php if (! empty($property_bedrooms)) : ?>
                                            <li><i class="flaticon-bed"></i> <?php echo esc_html($property_bedrooms); ?> Bedrooms</li>
                                        <?php endif; ?>
                                        <?php if (! empty($property_garage)) : ?>
                                            <li><i class="flaticon-car"></i> <?php echo esc_html($property_garage); ?> Garage</li>
                                        <?php endif; ?>
                                        <?php if (! empty($property_bathroom)) : ?>
                                            <li><i class="flaticon-bathtub"></i> <?php echo esc_html($property_bathroom); ?> Bathroom</li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $index++; ?>
                <?php endwhile; ?>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="alert alert-info text-center">No properties found.</div>
            <?php endif; ?>

            <!-- Load More -->
            <div class="load-more-btn text-center">
                <a href="#" class="theme-btn btn-style-two js-load-more-properties">Load More</a>
            </div>

            <!-- Pagination -->

        </div>
    </section>
    <!--End Propery Modern View -->
    <script> 
        document.addEventListener("DOMContentLoaded", function() {
            const items = Array.from(document.querySelectorAll(".property-item"));
            const loadmoreBtn = document.querySelector(".js-load-more-properties");

            if(!items.length || !loadmoreBtn) {
                return;
            }

            const perPage = 2;
            let visibleCount = 0;

            const updateItems = function () {
                items.forEach(function(item,index) {
                    item.style.display = index < visibleCount ? '' : 'none';
                });

                if(visibleCount >= items.length) {
                    loadmoreBtn.style.display = "none";
                    return;
                }

                loadmoreBtn.style.display = "inline-block";
            }

            visibleCount = Math.min(visibleCount + perPage, items.length);
            updateItems();

            loadmoreBtn.addEventListener("click", function(event){
                event.preventDefault(); 
                visibleCount = Math.min(visibleCount + perPage, items.length);
                updateItems();
            })
        })

    </script>

    

<?php get_footer(); ?>