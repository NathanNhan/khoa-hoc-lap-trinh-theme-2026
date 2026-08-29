<?php
/**
 * Template Name: Submit Property
 *
 * @package Willies
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$form_errors = array();
$submitted   = false;

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['willies_submit_property'] ) ) {
	if ( ! is_user_logged_in() ) {
		$form_errors[] = __( 'You must be logged in to submit a property.', 'willies' );
	} elseif ( ! isset( $_POST['willies_submit_property_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['willies_submit_property_nonce'] ) ), 'willies_submit_property' ) ) {
		$form_errors[] = __( 'The form security check failed. Please try again.', 'willies' );
	}

	$title       = isset( $_POST['property_title'] ) ? sanitize_text_field( wp_unslash( $_POST['property_title'] ) ) : '';
	$location    = isset( $_POST['property_location'] ) ? sanitize_text_field( wp_unslash( $_POST['property_location'] ) ) : '';
	$city        = isset( $_POST['property_city'] ) ? sanitize_text_field( wp_unslash( $_POST['property_city'] ) ) : '';
	$price       = isset( $_POST['property_price'] ) ? sanitize_text_field( wp_unslash( $_POST['property_price'] ) ) : '';
	$status      = isset( $_POST['property_status'] ) ? sanitize_key( wp_unslash( $_POST['property_status'] ) ) : '';
	$area        = isset( $_POST['property_area'] ) ? sanitize_text_field( wp_unslash( $_POST['property_area'] ) ) : '';
	$bedrooms    = isset( $_POST['property_bedrooms'] ) ? absint( $_POST['property_bedrooms'] ) : 0;
	$garage      = isset( $_POST['property_garage'] ) ? absint( $_POST['property_garage'] ) : 0;
	$bathroom    = isset( $_POST['property_bathroom'] ) ? absint( $_POST['property_bathroom'] ) : 0;
	$description = isset( $_POST['property_description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['property_description'] ) ) : '';
	$term_slug   = isset( $_POST['property_category'] ) ? sanitize_title( wp_unslash( $_POST['property_category'] ) ) : '';

	if ( '' === $title ) {
		$form_errors[] = __( 'Please enter a property title.', 'willies' );
	}
	if ( '' === $location ) {
		$form_errors[] = __( 'Please enter the property location.', 'willies' );
	}
	if ( ! in_array( $status, array( 'sale', 'rent' ), true ) ) {
		$form_errors[] = __( 'Please choose a valid property status.', 'willies' );
	}

	if ( empty( $form_errors ) ) {
		$property_id = wp_insert_post(
			array(
				'post_title'   => $title,
				'post_content' => $description,
				'post_excerpt' => wp_trim_words( $description, 30 ),
				'post_status'  => 'pending',
				'post_type'    => 'property',
				'post_author'  => get_current_user_id(),
			),
			true
		);

		if ( is_wp_error( $property_id ) ) {
			$form_errors[] = $property_id->get_error_message();
		} else {
			$property_fields = array(
				'property_location' => $location,
				'property_city'     => $city,
				'property_price'    => $price,
				'property_status'   => array( $status ),
				'property_area'     => $area,
				'property_bedrooms' => $bedrooms,
				'property_garage'   => $garage,
				'property_bathroom' => $bathroom,
				'property_description' => $description,
			);

			foreach ( $property_fields as $field_name => $field_value ) {
				if ( function_exists( 'update_field' ) ) {
					update_field( $field_name, $field_value, $property_id );
				} else {
					update_post_meta( $property_id, $field_name, $field_value );
				}
			}

			if ( $term_slug && taxonomy_exists( 'property-type' ) ) {
				wp_set_object_terms( $property_id, $term_slug, 'property-type' );
			}

			if ( ! empty( $_FILES['property_image']['name'] ) ) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				$attachment_id = media_handle_upload( 'property_image', $property_id );

				if ( ! is_wp_error( $attachment_id ) ) {
					set_post_thumbnail( $property_id, $attachment_id );
				}
			}

			$redirect_url = add_query_arg( 'property_submitted', '1', get_permalink() );
			wp_safe_redirect( $redirect_url );
			exit;
		}
	}
}

get_header();

$property_terms = taxonomy_exists( 'property-type' ) ? get_terms(
	array(
	'taxonomy'   => 'property-type',
	'hide_empty' => false,
	)
) : array();
?>

<section class="page-title" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/background/16.jpg' ); ?>');">
	<div class="auto-container">
		<div class="inner-container clearfix">
			<h1><?php esc_html_e( 'Submit Property', 'willies' ); ?></h1>
			<ul class="bread-crumb clearfix">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'willies' ); ?></a></li>
				<li><?php esc_html_e( 'Submit Property', 'willies' ); ?></li>
			</ul>
		</div>
	</div>
</section>

<section class="sidebar-page-container">
	<div class="auto-container">
		<div class="row">
			<div class="content-side col-lg-12 col-md-12 col-sm-12">
				<div class="property-submit-form">
					<?php if ( isset( $_GET['property_submitted'] ) ) : ?>
						<div class="alert alert-success"><?php esc_html_e( 'Your property has been submitted and is waiting for approval.', 'willies' ); ?></div>
					<?php endif; ?>

					<?php if ( ! empty( $form_errors ) ) : ?>
						<div class="alert alert-danger">
							<?php foreach ( $form_errors as $form_error ) : ?>
								<p><?php echo esc_html( $form_error ); ?></p>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( ! is_user_logged_in() ) : ?>
						<div class="alert alert-info">
							<?php
							printf(
								wp_kses_post( __( 'Please <a href="%s">log in</a> to submit a property.', 'willies' ) ),
								esc_url( wp_login_url( get_permalink() ) )
							);
							?>
						</div>
					<?php else : ?>
						<form method="post" enctype="multipart/form-data">
							<?php wp_nonce_field( 'willies_submit_property', 'willies_submit_property_nonce' ); ?>
							<input type="hidden" name="willies_submit_property" value="1">

							<div class="title"><h3><?php esc_html_e( 'Basic Information', 'willies' ); ?></h3></div>
							<div class="row">
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<label for="property_title"><?php esc_html_e( 'Property Title', 'willies' ); ?></label>
									<input id="property_title" type="text" name="property_title" value="<?php echo isset( $title ) ? esc_attr( $title ) : ''; ?>" required>
								</div>
								<div class="form-group col-lg-3 col-md-6 col-sm-12">
									<label for="property_status"><?php esc_html_e( 'Status', 'willies' ); ?></label>
									<select id="property_status" name="property_status" required>
										<option value=""><?php esc_html_e( 'Choose status', 'willies' ); ?></option>
										<option value="sale" <?php selected( isset( $status ) ? $status : '', 'sale' ); ?>><?php esc_html_e( 'For Sale', 'willies' ); ?></option>
										<option value="rent" <?php selected( isset( $status ) ? $status : '', 'rent' ); ?>><?php esc_html_e( 'For Rent', 'willies' ); ?></option>
									</select>
								</div>
								<div class="form-group col-lg-3 col-md-6 col-sm-12">
									<label for="property_category"><?php esc_html_e( 'Property Type', 'willies' ); ?></label>
									<select id="property_category" name="property_category">
										<option value=""><?php esc_html_e( 'Choose type', 'willies' ); ?></option>
										<?php if ( ! is_wp_error( $property_terms ) ) : foreach ( $property_terms as $property_term ) : ?>
											<option value="<?php echo esc_attr( $property_term->slug ); ?>" <?php selected( isset( $term_slug ) ? $term_slug : '', $property_term->slug ); ?>><?php echo esc_html( $property_term->name ); ?></option>
										<?php endforeach; endif; ?>
									</select>
								</div>
							</div>

							<div class="title"><h3><?php esc_html_e( 'Property Details', 'willies' ); ?></h3></div>
							<div class="row">
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<label for="property_location"><?php esc_html_e( 'Location / Address', 'willies' ); ?></label>
									<input id="property_location" type="text" name="property_location" value="<?php echo isset( $location ) ? esc_attr( $location ) : ''; ?>" required>
								</div>
								<div class="form-group col-lg-6 col-md-6 col-sm-12">
									<label for="property_city"><?php esc_html_e( 'City', 'willies' ); ?></label>
									<input id="property_city" type="text" name="property_city" value="<?php echo isset( $city ) ? esc_attr( $city ) : ''; ?>">
								</div>
								<div class="form-group col-lg-3 col-md-6 col-sm-12">
									<label for="property_price"><?php esc_html_e( 'Price', 'willies' ); ?></label>
									<input id="property_price" type="text" name="property_price" value="<?php echo isset( $price ) ? esc_attr( $price ) : ''; ?>">
								</div>
								<div class="form-group col-lg-3 col-md-6 col-sm-12">
									<label for="property_area"><?php esc_html_e( 'Area', 'willies' ); ?></label>
									<input id="property_area" type="text" name="property_area" value="<?php echo isset( $area ) ? esc_attr( $area ) : ''; ?>">
								</div>
								<div class="form-group col-lg-2 col-md-6 col-sm-12">
									<label for="property_bedrooms"><?php esc_html_e( 'Bedrooms', 'willies' ); ?></label>
									<input id="property_bedrooms" type="number" min="0" name="property_bedrooms" value="<?php echo isset( $bedrooms ) ? esc_attr( $bedrooms ) : ''; ?>">
								</div>
								<div class="form-group col-lg-2 col-md-6 col-sm-12">
									<label for="property_bathroom"><?php esc_html_e( 'Bathrooms', 'willies' ); ?></label>
									<input id="property_bathroom" type="number" min="0" name="property_bathroom" value="<?php echo isset( $bathroom ) ? esc_attr( $bathroom ) : ''; ?>">
								</div>
								<div class="form-group col-lg-2 col-md-6 col-sm-12">
									<label for="property_garage"><?php esc_html_e( 'Garage', 'willies' ); ?></label>
									<input id="property_garage" type="number" min="0" name="property_garage" value="<?php echo isset( $garage ) ? esc_attr( $garage ) : ''; ?>">
								</div>
								<div class="form-group col-lg-12">
									<label for="property_description"><?php esc_html_e( 'Description', 'willies' ); ?></label>
									<textarea id="property_description" name="property_description" rows="7"><?php echo isset( $description ) ? esc_textarea( $description ) : ''; ?></textarea>
								</div>
							</div>

							<div class="title"><h3><?php esc_html_e( 'Featured Image', 'willies' ); ?></h3></div>
							<div class="form-group">
								<input type="file" name="property_image" accept="image/jpeg,image/png,image/webp">
							</div>
							<button type="submit" class="theme-btn btn-style-two"><?php esc_html_e( 'Submit Property', 'willies' ); ?></button>
						</form>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
