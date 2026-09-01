<?php
/**
 * Template Name: Login Page
 * Description: Trang đăng nhập tài khoản WordPress.
 *
 * @package Willies
 */

$login_errors = array();
$login_username = '';
$redirect_to = home_url( '/' );


if ( is_user_logged_in() ) {
	wp_safe_redirect( $redirect_to );
	exit;
}

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['submit-form'] ) ) {
	if ( ! isset( $_POST['login_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['login_nonce'] ) ), 'login_action' ) ) {
		$login_errors[] = __( 'Kiểm tra bảo mật thất bại, vui lòng thử lại.', 'willies' );
	} else {
		$login_username = isset( $_POST['username'] ) ? sanitize_text_field( wp_unslash( $_POST['username'] ) ) : '';
		$password       = isset( $_POST['password'] ) ? wp_unslash( $_POST['password'] ) : '';
		$remember       = ! empty( $_POST['rememberme'] );

		if ( '' === $login_username || '' === $password ) {
			$login_errors[] = __( 'Vui lòng nhập tên đăng nhập hoặc email và mật khẩu.', 'willies' );
		} else {
			$user = wp_signon(
				array(
					'user_login'    => $login_username,
					'user_password' => $password,
					'remember'      => $remember,
				),
				is_ssl()
			);

			if ( is_wp_error( $user ) ) {
				$login_errors[] = __( 'Tên đăng nhập hoặc mật khẩu không đúng.', 'willies' );
			} else {
				wp_safe_redirect( $redirect_to );
				exit;
			}
		}
	}
}

get_header();
?>

<div class="page-content login-page">
	<div class="container">
		<div class="row clearfix">
			<div class="column col-md-12 col-sm-12 col-xs-12">
				<h2 class="pt-5 pb-5"><?php esc_html_e( 'Login', 'willies' ); ?></h2>

				<div class="login-form">
					<?php if ( ! empty( $login_errors ) ) : ?>
						<div class="alert alert-danger" role="alert">
							<ul>
								<?php foreach ( $login_errors as $error ) : ?>
									<li><?php echo esc_html( $error ); ?></li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<form method="post" action="<?php echo esc_url( get_permalink() ); ?>">
						<?php wp_nonce_field( 'login_action', 'login_nonce' ); ?>
						<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect_to ); ?>">

						<div class="form-group">
							<label for="login-username"><?php esc_html_e( 'Username or Email Address', 'willies' ); ?></label>
							<input type="text" id="login-username" name="username" placeholder="<?php esc_attr_e( 'Name or Email', 'willies' ); ?>" value="<?php echo esc_attr( $login_username ); ?>" autocomplete="username" required>
						</div>

						<div class="form-group">
							<label for="login-password"><?php esc_html_e( 'Enter Your Password', 'willies' ); ?></label>
							<input type="password" id="login-password" name="password" placeholder="<?php esc_attr_e( 'Password', 'willies' ); ?>" autocomplete="current-password" required>
						</div>

						<div class="clearfix">
							<div class="pull-left">
								<div class="form-group check-box">
									<input type="checkbox" name="rememberme" id="account-option-1" value="forever">
									<label for="account-option-1"><?php esc_html_e( 'Remember me', 'willies' ); ?></label>
								</div>
							</div>
					
							<div class="pull-right">
								<div class="form-group no-margin">
									<button class="theme-btn btn-style-one" type="submit" name="submit-form">
										<?php esc_html_e( 'Login', 'willies' ); ?>
									</button>
								</div>
							</div>
						</div>

						<div class="form-group">
							<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="psw"><?php esc_html_e( 'Lost your password?', 'willies' ); ?></a>
						</div>
						<div class="form-group">
							<a href="<?php echo esc_url( home_url('/register') ); ?>" class="register"><?php esc_html_e( 'Register', 'willies' ); ?></a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
get_footer();