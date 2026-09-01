<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Willies
 */

get_header();
?>

	<!--Error Section-->
    <section class="error-section">
        <div class="auto-container">
            <div class="error-title">4<span class="theme_color">0</span>4</div>
            <h4>Category not found</h4>
            <div class="text">Please try one of the following pages:</div>
            <a href="<?= home_url(); ?>" class="theme-btn btn-style-one">Home Page</a>
        </div>
    </section>
    <!--Error Section-->

<?php
get_footer();
