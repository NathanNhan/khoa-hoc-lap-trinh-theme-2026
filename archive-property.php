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
        // 

        if (have_posts()) :
            $index = 1;
            while (have_posts()) : the_post();

                get_template_part('template-parts/content', 'property');
                $index++;
            endwhile;
            wp_reset_postdata();
        else :
        ?>
            <div class="alert alert-info text-center">No properties found.</div>
        <?php
        endif;

        ?>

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

        if (!items.length || !loadmoreBtn) {
            return;
        }

        const perPage = 2;
        let visibleCount = 0;

        const updateItems = function() {
            items.forEach(function(item, index) {
                item.style.display = index < visibleCount ? '' : 'none';
            });

            if (visibleCount >= items.length) {
                loadmoreBtn.style.display = "none";
                return;
            }

            loadmoreBtn.style.display = "inline-block";
        }

        visibleCount = Math.min(visibleCount + perPage, items.length);
        updateItems();

        loadmoreBtn.addEventListener("click", function(event) {
            event.preventDefault();
            visibleCount = Math.min(visibleCount + perPage, items.length);
            updateItems();
        })
    })
</script>



<?php get_footer(); ?>