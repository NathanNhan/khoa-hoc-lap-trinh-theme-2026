<?php

/**
 * Template Name: Submit Property
 *
 * @package Willies
 */

if (! defined('ABSPATH')) {
	exit;
}

$form_errors = array();
$submitted   = false;

if ('POST' === $_SERVER['REQUEST_METHOD'] && isset($_POST['willies_submit_property'])) {
	if (! is_user_logged_in()) {
		$form_errors[] = __('You must be logged in to submit a property.', 'willies');
	} elseif (! isset($_POST['willies_submit_property_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['willies_submit_property_nonce'])), 'willies_submit_property')) {
		$form_errors[] = __('The form security check failed. Please try again.', 'willies');
	}

	

	$title          = isset($_POST['property_title']) ? sanitize_text_field(wp_unslash($_POST['property_title'])) : '';
	$property_type  = isset($_POST['property_type']) ? sanitize_text_field(wp_unslash($_POST['property_type'])) : '';
	$location       = isset($_POST['property_location']) ? sanitize_text_field(wp_unslash($_POST['property_location'])) : '';
	$city           = isset($_POST['property_city']) ? sanitize_text_field(wp_unslash($_POST['property_city'])) : '';
	$price          = isset($_POST['property_price']) ? sanitize_text_field(wp_unslash($_POST['property_price'])) : '';
	$status         = isset($_POST['property_status']) ? sanitize_key(wp_unslash($_POST['property_status'])) : '';
	$area           = isset($_POST['property_area']) ? sanitize_text_field(wp_unslash($_POST['property_area'])) : '';
	$bedrooms       = isset($_POST['property_bedrooms']) ? absint($_POST['property_bedrooms']) : 0;
	$garage         = isset($_POST['property_garage']) ? absint($_POST['property_garage']) : 0;
	$bathroom       = isset($_POST['property_bathroom']) ? absint($_POST['property_bathroom']) : 0;
	$description    = isset($_POST['property_description']) ? sanitize_textarea_field(wp_unslash($_POST['property_description'])) : '';
	$contact_name   = isset($_POST['agent_name']) ? sanitize_text_field(wp_unslash($_POST['agent_name'])) : '';
	$contact_email  = isset($_POST['agent_email']) ? sanitize_email(wp_unslash($_POST['agent_email'])) : '';
	$contact_phone  = isset($_POST['agent_phone']) ? sanitize_text_field(wp_unslash($_POST['agent_phone'])) : '';
	

	if ('' === $title) {
		$form_errors[] = __('Please enter a property title.', 'willies');
	}
	if ('' === $location) {
		$form_errors[] = __('Please enter the property location.', 'willies');
	}
	if ('' === $city) {
		$form_errors[] = __('Please enter the property city.', 'willies');
	}
	if (! in_array($status, array('sale', 'rent'), true)) {
		$form_errors[] = __('Please choose a valid property status.', 'willies');
	}
	if ('' === $contact_name || '' === $contact_email || '' === $contact_phone) {
		$form_errors[] = __('Please complete the contact information.', 'willies');
	}

	if (empty($form_errors)) {
		$property_id = wp_insert_post(
			array(
				'post_title'    => $title,
				'post_content'  => $description,
				'post_excerpt'  => wp_trim_words($description, 30),
				'post_status'   => 'pending',
				'post_type'     => 'property',
				'post_author'   => get_current_user_id(),
				'post_date_gmt' => current_time('mysql', 1),
			),
			true
		);

		if (is_wp_error($property_id)) {
			$form_errors[] = $property_id->get_error_message();
		} else {
			$property_fields = array(
				'property_location'       => $location,
				'property_city'           => $city,
				'property_price'          => $price,
				'property_status'         => array($status),
				'property_area'           => $area,
				'property_bedrooms'       => $bedrooms,
				'property_garage'         => $garage,
				'property_bathroom'       => $bathroom,
				'property_description'    => $description,
				'agent_name'   => $contact_name,
				'agent_email'  => $contact_email,
				'agent_phone'  => $contact_phone,
			);

			foreach ($property_fields as $field_name => $field_value) {
				if (function_exists('update_field')) {
					update_field($field_name, $field_value, $property_id);
				} else {
					update_post_meta($property_id, $field_name, $field_value);
				}
			}

			
			if ($property_type && taxonomy_exists('property-type')) {
				wp_set_object_terms($property_id, $property_type, 'property-type', false);
			}


			if (! empty($_FILES['property_image']['name'])) {
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
				$attachment_id = media_handle_upload('property_image', $property_id);

				if (! is_wp_error($attachment_id)) {
					set_post_thumbnail($property_id, $attachment_id);
				}
			}

			//update property gallery media
			if(!empty($_FILES['property_gallery']['name'][0])) {
				//Bước 1: Gọi các thư viện có sẵn wordpress để upload hình ảnh
				require_once ABSPATH . 'wp-admin/includes/file.php';
				require_once ABSPATH . 'wp-admin/includes/media.php';
				require_once ABSPATH . 'wp-admin/includes/image.php';
                //Bước 2: Khai báo biến gallery_id là mảng rổng
				$gallery_ids = [];
				//Bước 3: Đi vòng lặp vào từng hình ảnh để dùng hàm media_handle_upload up hình ảnh lên trên media wordpress
				foreach($_FILES['property_gallery']['name'] as $key => $name) {
					$_FILES['image'] = [
						'name' => $_FILES['property_gallery']['name'][$key],
						'type' => $_FILES['property_gallery']['type'][$key],
						'tmp_name' => $_FILES['property_gallery']['tmp_name'][$key],
						'error'  => $_FILES['property_gallery']['error'][$key],
						'size'   => $_FILES['property_gallery']['size'][$key]
					];
                    //Bước 4: Up thành công trả về id của hình ảnh đó
					$image_id = media_handle_upload('image', $property_id);
                    // Bước 5: Lưu ID hình ảnh vừa upload vào trong biến gallery id
					if(!is_wp_error( $image_id )) {
						$gallery_ids[] = $image_id;
					}

				}

				//Bước 6:cập nhật vào field gallery cho property tương ứng
				update_field('property_gallery', $gallery_ids, $property_id);

			}

			$redirect_url = add_query_arg('property_submitted', '1', get_permalink());
			wp_safe_redirect($redirect_url);
			exit;
		}
	}
}

get_header();

$property_terms = taxonomy_exists('property-type') ? get_terms(
	array(
		'taxonomy'   => 'property-type',
		'hide_empty' => false,
	)
) : array();
?>

<section class="page-title" style="background-image:url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/background/16.jpg'); ?>');">
	<div class="auto-container">
		<div class="inner-container clearfix">
			<h1><?php esc_html_e('Submit Property', 'willies'); ?></h1>
			<ul class="bread-crumb clearfix">
				<li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'willies'); ?></a></li>
				<li><?php esc_html_e('Submit Property', 'willies'); ?></li>
			</ul>
		</div>
	</div>
</section>

<section class="sidebar-page-container">
	<div class="auto-container">
		<div class="row">
			<div class="column col-lg-12">
				<div class="properties-box">
					<div class="inner-container">
						<div class="property-submit-form">
							<?php if (! empty($form_errors)) : ?>
								<div class="alert alert-danger" style="margin-bottom:20px;">
									<ul style="margin:0; padding-left:20px;">
										<?php foreach ($form_errors as $error) : ?>
											<li><?php echo esc_html($error); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>

							<?php if (isset($_GET['property_submitted']) && '1' === $_GET['property_submitted']) : ?>
								<div class="alert alert-success" style="margin-bottom:20px;">
									<?php esc_html_e('Your property has been submitted successfully and is waiting for review.', 'willies'); ?>
								</div>
							<?php endif; ?>

							<form method="post" action="" enctype="multipart/form-data">
								<?php wp_nonce_field('willies_submit_property', 'willies_submit_property_nonce'); ?>
								<input type="hidden" name="willies_submit_property" value="1">

								<div class="title">
									<h3><?php esc_html_e('Basic Info', 'willies'); ?></h3>
								</div>
								<div class="row">
									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Property Title', 'willies'); ?></label>
										<input type="text" name="property_title" placeholder="Property Title" value="<?php echo esc_attr(isset($_POST['property_title']) ? wp_unslash($_POST['property_title']) : ''); ?>" required>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Property Type', 'willies'); ?></label>
										<select name="property_type" class="custom-select-box">
											<option value=""><?php esc_html_e('Property Type', 'willies'); ?></option>
											<?php if ($property_terms) : foreach ($property_terms as $term) : ?>
												<option value="<?php echo esc_attr($term->slug); ?>" <?php selected(isset($_POST['property_type']) ? sanitize_title(wp_unslash($_POST['property_type'])) : '', $term->slug); ?>><?php echo esc_html($term->name); ?></option>
											<?php endforeach; endif; ?>
										</select>
									</div>


									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Status', 'willies'); ?></label>
										<select name="property_status" class="custom-select-box" required>
											<option value=""><?php esc_html_e('Status', 'willies'); ?></option>
											<option value="rent" <?php selected(isset($_POST['property_status']) ? sanitize_key(wp_unslash($_POST['property_status'])) : '', 'rent'); ?>><?php esc_html_e('Rent', 'willies'); ?></option>
											<option value="sale" <?php selected(isset($_POST['property_status']) ? sanitize_key(wp_unslash($_POST['property_status'])) : '', 'sale'); ?>><?php esc_html_e('Sale', 'willies'); ?></option>
										</select>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Area', 'willies'); ?></label>
										<input type="text" name="property_area" placeholder="SqFt" value="<?php echo esc_attr(isset($_POST['property_area']) ? wp_unslash($_POST['property_area']) : ''); ?>">
									</div>


									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Bed Room', 'willies'); ?></label>
										<input type="number" min="0" name="property_bedrooms" placeholder="Bedrooms" value="<?php echo esc_attr(isset($_POST['property_bedrooms']) ? absint($_POST['property_bedrooms']) : ''); ?>">
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Bathroom', 'willies'); ?></label>
										<input type="number" min="0" name="property_bathroom" placeholder="Bathrooms" value="<?php echo esc_attr(isset($_POST['property_bathroom']) ? absint($_POST['property_bathroom']) : ''); ?>">
									</div>
								</div>

								<div class="title">
									<h3><?php esc_html_e('Address', 'willies'); ?></h3>
								</div>
								<div class="row">
									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Address', 'willies'); ?></label>
										<input type="text" name="property_location" placeholder="Address" value="<?php echo esc_attr(isset($_POST['property_location']) ? wp_unslash($_POST['property_location']) : ''); ?>" required>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Country', 'willies'); ?></label>
										<input type="text" name="property_country" placeholder="Country" value="<?php echo esc_attr(isset($_POST['property_country']) ? wp_unslash($_POST['property_country']) : ''); ?>">
									</div>


									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Price', 'willies'); ?></label>
										<input type="text" name="property_price" placeholder="Price" value="<?php echo esc_attr(isset($_POST['property_price']) ? wp_unslash($_POST['property_price']) : ''); ?>">
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('City', 'willies'); ?></label>
										<input type="text" name="property_city" placeholder="City" value="<?php echo esc_attr(isset($_POST['property_city']) ? wp_unslash($_POST['property_city']) : ''); ?>">
									</div>
								</div>

								<div class="title">
									<h3><?php esc_html_e('Property Gallery', 'willies'); ?></h3>
								</div>
								<div class="row">
									<div class="form-group col-lg-12">
										<div id="myDropZone" class="dropzone dropzone-design">
											<label class="dz-default dz-message" style="display:block; cursor:pointer;">
												<span><?php esc_html_e('Drop files here to upload or browse for featured image', 'willies'); ?></span>
												<input id="featured_img" type="file" name="property_image" accept="image/*" style="display:none;">

											</label>
											<img id="previewImage" src="" alt="Ảnh xem trước" style="max-width: 300px; display:none; margin: 0 auto;"  />
										</div>
									</div>

									<div class="form-group col-lg-12">
										<div id="myDropZone" class="dropzone dropzone-design">
											<label class="dz-default dz-message" style="display:block; cursor:pointer;">
												<span><?php esc_html_e('Drop files here to upload or browse for gallery', 'willies'); ?></span>
												<input id="gallery_img" type="file" name="property_gallery[]" accept="image/*" style="display:none;" multiple>
											</label>
											<div class="previewContainer" id="previewContainer">

											</div>
										</div>
									</div>

									
								</div>

								<div class="title">
									<h3><?php esc_html_e('Detailed Information', 'willies'); ?></h3>
								</div>
								<div class="row">
									<div class="form-group col-lg-12">
										<textarea name="property_description" placeholder="Detailed Information"><?php echo esc_textarea(isset($_POST['property_description']) ? wp_unslash($_POST['property_description']) : ''); ?></textarea>
									</div>
								</div>
					
								<div class="title">
									<h3><?php esc_html_e('Contact Info', 'willies'); ?></h3>
								</div>
								<div class="row">
									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Name', 'willies'); ?></label>
										<input type="text" name="agent_name" placeholder="Name" value="<?php echo esc_attr(isset($_POST['agent_name']) ? wp_unslash($_POST['agent_name']) : ''); ?>" required>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Email', 'willies'); ?></label>
										<input type="email" name="agent_email" placeholder="Email" value="<?php echo esc_attr(isset($_POST['agent_email']) ? wp_unslash($_POST['agent_email']) : ''); ?>" required>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<label><?php esc_html_e('Phone', 'willies'); ?></label>
										<input type="text" name="agent_phone" placeholder="Phone" value="<?php echo esc_attr(isset($_POST['agent_phone']) ? wp_unslash($_POST['agent_phone']) : ''); ?>" required>
									</div>

									<div class="form-group col-lg-3 col-md-6 col-sm-12">
										<button type="submit" class="theme-btn btn-style-one"><?php esc_html_e('Submit Property', 'willies'); ?></button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
	//xử lý preview 1 hình ảnh 
	const inputFeaturedImage = document.getElementById('featured_img');
	const previewImage = document.getElementById('previewImage');

	inputFeaturedImage.addEventListener('change', function(event) {
		const file = event.target.files[0];
		//Kiểm tra xem người dùng đã chọn file hay chưa
		if(file) {
			const reader = new FileReader();
			//khi file dc đọc thành công
			reader.onload = function(e) {
				previewImage.src = e.target.result;
				previewImage.style.display = 'block';
			}
			//Đọc file dưới dạng chuỗi data url
			reader.readAsDataURL(file);
		} else {
			//Ẩn ảnh nếu không có file nào dc chọn
			previewImage.src=""; 
			previewImage.style.display = 'none';
		}
	})
	//Xử lý preview nhiều hình ảnh
	const inputGalleryImg = document.getElementById('gallery_img');
	const previewContainer = document.getElementById('previewContainer');

	inputGalleryImg.addEventListener('change', function(event) {
		//xóa sách ảnh cũ nếu có
		previewContainer.innerHTML = ''; 

		const files = event.target.files;

		//Kiểm tra nếu có file dc chọn
		if(files && files.length > 0) {
			//chuyển đổi fileList thành Array để lặp từng file
			Array.from(files).forEach(file => {
				//Kiểm tra định dạng file phải là hình ảnh 
				//'image/jpeg; image/png'
				if(!file.type.startsWith('image/')) return;
				//sử dụng phương pháp URL.createObjectURL
				const imageURL = URL.createObjectURL(file);

				//Tạo thể img mới cho từng hình ảnh 
				const img = document.createElement("img");
				img.src = imageURL;
				img.classList.add('preview-item');

				//Giải phóng bộ nhớ khi tải ảnh xong 
				img.onload = function() {
					URL.revokeObjectURL(imageURL);
				}

				//Thêm thẻ img vào vùng chứa
				previewContainer.appendChild(img);
			})
		}
	})
</script>

<?php get_footer(); ?>