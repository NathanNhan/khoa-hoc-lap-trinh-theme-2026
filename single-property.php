<?php

/**
 * The template for displaying all single property
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-property
 *
 * @package Willies
 */

get_header();

if (have_posts()) :
    while (have_posts()) : the_post();
        $property_id = get_the_ID();
        $property_title = get_the_title();

        if (function_exists('get_field')) {
            $property_location = get_field('property_location');
            $property_price = get_field('property_price');
            $property_status = get_field('property_status');
            $property_area = get_field('property_area');
            $property_bedrooms = get_field('property_bedrooms');
            $property_garage = get_field('property_garage');
            $property_bathroom = get_field('property_bathroom');
            $property_gallery = get_field('property_gallery');
            $property_description = get_field('property_description');
            $property_essential = get_field('property_essential');
            $property_amenities = get_field('property_amenities');
            $property_floor = get_field('property_floor');
            $property_nearby = get_field('property_nearby');
            $property_map = get_field('property_map');
            $agent_name = get_field('agent_name');
            $agent_position = get_field('agent_position');
            $agent_phone = get_field('agent_phone');
            $agent_email = get_field('agent_email');
            $agent_address = get_field('agent_address');
            $agent_facebook = get_field('agent_facebook');
            $agent_twitter = get_field('agent_twitter');
            $agent_google = get_field('agent_google');
            $agent_dribble = get_field('agent_dribble');
            $agent_pinterest = get_field('agent_pinterest');
            $view_profile = get_field('view_profile');
            $my_properties = get_field('my_properties');
            $agent_profile = get_field('agent_profile');
        } else {
            $property_location = '';
            $property_price = '';
            $property_status = '';
            $property_area = '';
            $property_bedrooms = '';
            $property_garage = '';
            $property_bathroom = '';
            $property_gallery = array();
            $property_description = '';
            $property_essential = '';
            $property_amenities = '';
            $property_floor = array();
            $property_nearby = '';
            $property_map = '';
            $agent_name = '';
            $agent_position = '';
            $agent_phone = '';
            $agent_email = '';
            $agent_address = '';
            $agent_facebook = '';
            $agent_twitter = '';
            $agent_google = '';
            $agent_dribble = '';
            $agent_pinterest = '';
            $view_profile = array();
            $my_properties = array();
            $agent_profile = '';
        }

        $status_values = is_array($property_status) ? $property_status : array_filter(preg_split('/\s*,\s*|\s*\r\n\s*|\s*\n\s*/', (string) $property_status));
        $status_label = ! empty($status_values) ? implode(', ', array_map('ucfirst', $status_values)) : 'Available';

        $gallery_images = array();
        if (! empty($property_gallery)) {
            foreach ((array) $property_gallery as $gallery_item) {
                if (is_array($gallery_item) && ! empty($gallery_item['url'])) {
                    $gallery_images[] = $gallery_item['url'];
                } elseif (is_numeric($gallery_item)) {
                    $gallery_images[] = wp_get_attachment_image_url($gallery_item, 'full');
                } elseif (! empty($gallery_item)) {
                    $gallery_images[] = $gallery_item;
                }
            }
        }

        if (empty($gallery_images) && has_post_thumbnail($property_id)) {
            $gallery_images[] = get_the_post_thumbnail_url($property_id, 'full');
        }



        $property_title_text = ! empty($property_title) ? $property_title : 'Property Detail';
        $property_location_text = ! empty($property_location) ? $property_location : 'Location not specified';
        $property_price_text = ! empty($property_price) ? $property_price : 'Price on request';
        $agent_name_text = ! empty($agent_name) ? $agent_name : 'Agent';
        $agent_position_text = ! empty($agent_position) ? $agent_position : 'Real Estate Agent';
        $agent_phone_text = ! empty($agent_phone) ? $agent_phone : '';
        $agent_email_text = ! empty($agent_email) ? $agent_email : '';
        $agent_address_text = ! empty($agent_address) ? $agent_address : '';
        $agent_profile_url = is_array($agent_profile) && ! empty($agent_profile['url']) ? $agent_profile['url'] : (is_numeric($agent_profile) ? wp_get_attachment_image_url($agent_profile, 'full') : $agent_profile);
        $agent_profile_html = ! empty($agent_profile_url) ? '<img src="' . esc_url($agent_profile_url) . '" alt="' . esc_attr($agent_name_text) . '">' : '<img src="' . esc_url(get_template_directory_uri() . '/images/resource/agent-img.jpg') . '" alt="' . esc_attr($agent_name_text) . '">';

        $property_post_type = get_post_type($property_id) ?: 'property';
        $taxonomy_candidates = array();
        if (taxonomy_exists('property-type')) {
            $taxonomy_candidates[] = 'property-type';
        }
        //khi mà biến taxonomy candidates = rỗng thì nó sẽ lấy danh sách taxonomy của post type property và gán vào biến taxonomy candidates
        if (empty($taxonomy_candidates)) {
            $taxonomy_candidates = get_object_taxonomies($property_post_type, 'names');
        }
        
        $property_taxonomy = ! empty($taxonomy_candidates) ? $taxonomy_candidates[0] : '';
        $property_terms = array();
        //$property_taxonomy="property-type" và taxonomy có tồn tại 
        if (! empty($property_taxonomy) && taxonomy_exists($property_taxonomy)) {
            $terms = get_terms(array(
                'taxonomy' => $property_taxonomy,
                'hide_empty' => true,
            ));
            if (! is_wp_error($terms) && ! empty($terms)) {
                $property_terms = $terms;
            }
        }
        

        $recent_properties_args = array(
            'post_type' => $property_post_type,
            'post_status' => 'publish',
            'posts_per_page' => 3,
            'post__not_in' => array($property_id),
            'orderby' => 'date',
            'order' => 'DESC',
        );
        $recent_properties = get_posts($recent_properties_args);
?>

        <section class="page-title" style="background-image:url('<?php echo esc_url(get_template_directory_uri() . '/images/background/16.jpg'); ?>');">
            <div class="auto-container">
                <div class="inner-container clearfix">
                    <h1><?php echo esc_html($property_title_text); ?></h1>
                    <ul class="bread-crumb clearfix">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'willies'); ?></a></li>
                        <li><?php echo esc_html($property_title_text); ?></li>
                    </ul>
                </div>
            </div>
        </section>

        <div class="sidebar-page-container" style="padding-block: 0!important;">
            <div class="auto-container">
                <div class="upper-info-box">
                    <div class="row">
                        <div class="about-property col-lg-8 col-md-12 col-sm-12">
                            <br/>
                            <?php if (! empty($property_location)) : ?>
                                <div class="location"><i class="la la-map-marker"></i> <?php echo esc_html($property_location); ?></div>
                            <?php endif; ?>
                            <ul class="property-info clearfix">
                                <?php if (! empty($property_area)) : ?>
                                    <li><i class="flaticon-dimension"></i> <?php echo esc_html($property_area); ?></li>
                                <?php endif; ?>
                                <?php if (! empty($property_bedrooms)) : ?>
                                    <li><i class="flaticon-bed"></i> <?php echo esc_html($property_bedrooms); ?></li>
                                <?php endif; ?>
                                <?php if (! empty($property_garage)) : ?>
                                    <li><i class="flaticon-car"></i> <?php echo esc_html($property_garage); ?> </li>
                                <?php endif; ?>
                                <?php if (! empty($property_bathroom)) : ?>
                                    <li><i class="flaticon-bathtub"></i> <?php echo esc_html($property_bathroom); ?></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                        <div class="price-column col-lg-4 col-md-12 col-sm-12">
                            <span class="title">Start From</span>
                            <div class="price"><?php echo esc_html($property_price_text); ?></div>
                            <?php if (! empty($status_label)) : ?>
                                <span class="status">For <?php echo esc_html($status_label); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="row clearfix">
                    <div class="content-side col-lg-8 col-md-12 col-sm-12">
                        <div class="property-detail">
                            <div class="upper-box">
                                <?php if (! empty($gallery_images)) : ?>
                                    <div class="carousel-outer">
                                        <ul class="image-carousel owl-carousel owl-theme">
                                            <?php foreach ($gallery_images as $gallery_image) : ?>
                                                <?php if (empty($gallery_image)) continue; ?>
                                                <li>
                                                    <a href="<?php echo esc_url($gallery_image); ?>" class="lightbox-image" title="<?php echo esc_attr($property_title_text); ?>">
                                                        <img src="<?php echo esc_url($gallery_image); ?>" alt="<?php echo esc_attr($property_title_text); ?>">
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>

                                        <ul class="thumbs-carousel owl-carousel owl-theme">
                                            <?php foreach ($gallery_images as $gallery_image) : ?>
                                                <?php if (empty($gallery_image)) continue; ?>
                                                <li><img src="<?php echo esc_url($gallery_image); ?>" alt="<?php echo esc_attr($property_title_text); ?>"></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (! empty($property_description)) : ?>
                                <div class="lower-content">
                                    <h4>Description</h4>
                                    <div class="property-description"><?php echo wp_kses_post(nl2br($property_description)); ?></div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($essential_lines) || ! empty($property_area) || ! empty($property_status) || ! empty($property_bedrooms) || ! empty($property_garage) || ! empty($property_bathroom)) : ?>
                                <div class="property-features">
                                    <h4>Essential Information</h4>
                                    <?= wp_kses_post($property_essential); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($amenity_lines)) : ?>
                                <div class="property-features">
                                    <h4>Home Amenities</h4>
                                    <?= wp_kses_post($property_amenities); ?>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($property_floor)) : ?>
                                <div class="flooring-tabs tabs-box">
                                    <div class="clearfix">
                                        <h4>Flooring Plans</h4>
                                        <ul class="tab-buttons">
                                            <?php $floor_index = 0; ?>
                                            <?php foreach ($property_floor as $floor_item) : ?>
                                                <?php $floor_title = is_array($floor_item) && ! empty($floor_item['floor_title']) ? $floor_item['floor_title'] : 'Floor ' . ($floor_index + 1); ?>
                                                <li data-tab="#floor-tab-<?php echo esc_attr($floor_index); ?>" class="tab-btn <?php echo 0 === $floor_index ? 'active-btn' : ''; ?>"><?php echo esc_html($floor_title); ?></li>
                                                <?php $floor_index++; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>

                                    <div class="tabs-content">
                                        <?php $floor_index = 0; ?>
                                        <?php foreach ($property_floor as $floor_item) : ?>
                                            <?php $floor_image = is_array($floor_item) && ! empty($floor_item['floor_image']) ? (is_array($floor_item['floor_image']) && ! empty($floor_item['floor_image']['url']) ? $floor_item['floor_image']['url'] : (is_numeric($floor_item['floor_image']) ? wp_get_attachment_image_url($floor_item['floor_image'], 'full') : $floor_item['floor_image'])) : ''; ?>
                                            <div class="tab <?php echo 0 === $floor_index ? 'active-tab' : ''; ?>" id="floor-tab-<?php echo esc_attr($floor_index); ?>">
                                                <div class="image-box">
                                                    <?php if (! empty($floor_image)) : ?>
                                                        <figure class="image"><img src="<?php echo esc_url($floor_image); ?>" alt="<?php echo esc_attr($floor_item['floor_title'] ?? 'Floor plan'); ?>"></figure>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php $floor_index++; ?>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (! empty($nearby_lines) || ! empty($property_map)) : ?>
                                <div class="nearest-places">
                                    <h4>Near By Place</h4>
                                    <div class="outer-box clearfix">
                                        <?= wp_kses_post($property_nearby); ?>

                                        <?php if (! empty($property_map)) : ?>
                                            <div class="map-column">
                                                <div class="map-outer">
                                                    <?= $property_map; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>


                </div>

                <div class="sidebar-side col-lg-4 col-md-12 col-sm-12">
                    <aside class="sidebar default-sidebar">
                        <div class="sidebar-widget agent-widget">
                            <div class="sidebar-title">
                                <h2>About Agent</h2>
                            </div>
                            <div class="widget-content">
                                <div class="image-box">
                                    <figure class="image"><?php echo $agent_profile_html; ?></figure>
                                </div>
                                <div class="info-box">
                                    <h4 class="name"><?php echo esc_html($agent_name_text); ?></h4>
                                    <span class="designation"><?php echo esc_html($agent_position_text); ?></span>
                                    <ul class="contact-info">
                                        <?php if (! empty($agent_phone_text)) : ?><li><strong>Phone:</strong> <?php echo esc_html($agent_phone_text); ?></li><?php endif; ?>
                                        <?php if (! empty($agent_email_text)) : ?><li><strong>Email:</strong> <a href="mailto:<?php echo esc_attr($agent_email_text); ?>"><?php echo esc_html($agent_email_text); ?></a></li><?php endif; ?>
                                        <?php if (! empty($agent_address_text)) : ?><li><strong>Address:</strong> <?php echo esc_html($agent_address_text); ?></li><?php endif; ?>
                                    </ul>
                                    <div class="follow-us">
                                        <ul class="social-links">
                                            <li class="link">Follow Us:</li>
                                            <?php $social_links = array(
                                                'facebook' => array('url' => $agent_facebook, 'icon' => 'la la-facebook'),
                                                'twitter' => array('url' => $agent_twitter, 'icon' => 'la la-twitter'),
                                                'google' => array('url' => $agent_google, 'icon' => 'la la-google-plus'),
                                                'dribble' => array('url' => $agent_dribble, 'icon' => 'la la-dribbble'),
                                                'pinterest' => array('url' => $agent_pinterest, 'icon' => 'la la-pinterest'),
                                            ); ?>
                                            <?php foreach ($social_links as $key => $social_link) : ?>
                                                <?php if (! empty($social_link['url'])) : ?>
                                                    <li><a href="<?php echo esc_url($social_link['url']); ?>" target="_blank" rel="noopener noreferrer"><i class="<?php echo esc_attr($social_link['icon']); ?>"></i></a></li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="btn-box">
                                        <?php if (! empty($view_profile)) : ?>
                                            <a href="<?php echo esc_url($view_profile['url'] ?? '#'); ?>" class="theme-btn btn-style-one" <?php echo ! empty($view_profile['target']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($view_profile['title'] ?: 'VIEW PROFILE'); ?></a>
                                        <?php else : ?>
                                            <a href="#" class="theme-btn btn-style-one">VIEW PROFILE</a>
                                        <?php endif; ?>

                                        <?php if (! empty($my_properties)) : ?>
                                            <a href="<?php echo esc_url($my_properties['url'] ?? '#'); ?>" class="theme-btn btn-style-six" <?php echo ! empty($my_properties['target']) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html($my_properties['title'] ?: 'MY PROPERTIES'); ?></a>
                                        <?php else : ?>
                                            <a href="#" class="theme-btn btn-style-six">MY PROPERTIES</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <?php if (! empty($property_terms)) : ?>
                            <div class="sidebar-widget categories">
                                <div class="sidebar-title">
                                    <h2>Category Properties</h2>
                                </div>
                                <ul class="cat-list">
                                    <?php foreach ($property_terms as $term) : ?>
                                        <?php $term_link = get_term_link($term); ?>
                                        <li>
                                            <a href="<?php echo esc_url($term_link); ?>">
                                                <?php echo esc_html($term->name); ?>
                                                <span><?php echo esc_html($term->count); ?></span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($recent_properties)) : ?>
                            <div class="sidebar-widget recent-properties">
                                <div class="sidebar-title">
                                    <h2>Recent Properties</h2>
                                </div>
                                <div class="widget-content">
                                    <?php foreach ($recent_properties as $recent_property) : ?>
                                        <?php
                                            $recent_id = $recent_property->ID;
                                            $recent_thumb = get_the_post_thumbnail_url($recent_id, 'medium');
                                            if (empty($recent_thumb)) {
                                                $recent_thumb = get_template_directory_uri() . '/images/resource/property-thumb-1.jpg';
                                            }
                                            $recent_location = get_field('property_location', $recent_id);
                                            $recent_price = get_field('property_price', $recent_id);
                                            $recent_status = get_field('property_status', $recent_id);
                                            $recent_status_label = '';
                                            //rent or sale -> string. Tuy nhiên vừa rent,sale,featured -> array
                                            //[rent,sale,featured]
                                            if (! empty($recent_status)) {
                                                if (is_array($recent_status)) {
                                                    $recent_status_label = ucfirst((string) $recent_status[0]);
                                                } else {
                                                    $recent_status_label = ucfirst((string) $recent_status);
                                                }
                                            }
                                        ?>
                                        <article class="post">
                                            <div class="post-thumb">
                                                <a href="<?php echo esc_url(get_permalink($recent_id)); ?>">
                                                    <img src="<?php echo esc_url($recent_thumb); ?>" alt="<?php echo esc_attr(get_the_title($recent_id)); ?>">
                                                    <?php if (! empty($recent_status_label)) : ?>
                                                        <span class="status"><?php echo esc_html($recent_status_label); ?></span>
                                                    <?php endif; ?>
                                                </a>
                                            </div>
                                            <?php if (! empty($recent_location)) : ?>
                                                <span class="location"><?php echo esc_html($recent_location); ?></span>
                                            <?php endif; ?>
                                            <h3><a href="<?php echo esc_url(get_permalink($recent_id)); ?>"><?php echo esc_html(get_the_title($recent_id)); ?></a></h3>
                                            <?php if (! empty($recent_price)) : ?>
                                                <div class="price"><?php echo esc_html($recent_price); ?></div>
                                            <?php endif; ?>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </div>
        <!-- End Sidebar Container -->

    <?php endwhile; ?>
<?php endif; ?>

<?php get_footer(); ?>