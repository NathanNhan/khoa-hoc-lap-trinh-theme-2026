<?php
/**
 * Template Name: Register Page
 * Description: Trang đăng ký tài khoản WordPress dựa trên theme Underscores (_s)
 *
 * @package UnderscoresTheme
 */

get_header();

// Nếu user đã đăng nhập thì chuyển hướng về trang chủ
if ( is_user_logged_in() ) {
    wp_redirect( home_url() );
    exit;
}

$register_errors = array();
$success_message = '';

if ( isset( $_POST['submit-form'] ) ) {

    // Kiểm tra nonce bảo mật
    if ( ! isset( $_POST['register_nonce'] ) || ! wp_verify_nonce( $_POST['register_nonce'], 'register_action' ) ) {
        $register_errors[] = __( 'Kiểm tra bảo mật thất bại, vui lòng thử lại.', 'willies' );
    } else {

        $username = isset( $_POST['username'] ) ? sanitize_user( wp_unslash( $_POST['username'] ) ) : '';
        $email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
        $password = isset( $_POST['password'] ) ? $_POST['password'] : '';

        if ( empty( $username ) || empty( $email ) || empty( $password ) ) {
            $register_errors[] = __( 'Vui lòng điền đầy đủ các trường bắt buộc.', 'willies' );
        }

        if ( ! empty( $email ) && ! is_email( $email ) ) {
            $register_errors[] = __( 'Địa chỉ email không hợp lệ.', 'willies' );
        }

        if ( ! empty( $username ) && username_exists( $username ) ) {
            $register_errors[] = __( 'Tên đăng nhập này đã được sử dụng.', 'willies' );
        }

        if ( ! empty( $email ) && email_exists( $email ) ) {
            $register_errors[] = __( 'Email này đã được đăng ký.', 'willies' );
        }

        if ( ! empty( $password ) && strlen( $password ) < 6 ) {
            $register_errors[] = __( 'Mật khẩu phải có ít nhất 6 ký tự.', 'willies' );
        }

        if ( empty( $register_errors ) ) {
            $user_id = wp_create_user( $username, $password, $email );

            if ( is_wp_error( $user_id ) ) {
                $register_errors[] = $user_id->get_error_message();
            } else {
                // Tự động đăng nhập user vừa tạo (có thể bỏ nếu không cần)
                wp_set_current_user( $user_id );
                wp_set_auth_cookie( $user_id );

                // Chuyển hướng sau khi đăng ký thành công — đổi URL theo ý bạn
                wp_safe_redirect( home_url( '/test-account' ) );
                exit;
            }
        }
    }
}
?>

<div class="page-content register-page">
    <div class="container">
        <div class="row clearfix">

            <div class="column col-md-12 col-sm-12 col-xs-12">
                <h2 class="pt-5 pb-5"><?php esc_html_e( 'Register', 'underscores-theme' ); ?></h2>

                <!-- Register Form -->
                <div class="login-form register-form">

                    <?php if ( ! empty( $register_errors ) ) : ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach ( $register_errors as $error ) : ?>
                                    <li><?php echo esc_html( $error ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $success_message ) ) : ?>
                        <div class="alert alert-success">
                            <p><?php echo esc_html( $success_message ); ?></p>
                        </div>
                    <?php endif; ?>

                    <!--Register Form-->
                    <form method="post" action="">
                        <?php wp_nonce_field( 'register_action', 'register_nonce' ); ?>

                        <div class="form-group">
                            <label for="reg-username"><?php esc_html_e( 'Username', 'underscores-theme' ); ?></label>
                            <input type="text" id="reg-username" name="username"
                                placeholder="<?php esc_attr_e( 'Your Username', 'underscores-theme' ); ?>"
                                value="<?php echo isset( $_POST['username'] ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="reg-email"><?php esc_html_e( 'Email Address', 'underscores-theme' ); ?></label>
                            <input type="email" id="reg-email" name="email"
                                placeholder="<?php esc_attr_e( 'Your Email', 'underscores-theme' ); ?>"
                                value="<?php echo isset( $_POST['email'] ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="reg-password"><?php esc_html_e( 'Enter Your Password', 'underscores-theme' ); ?></label>
                            <input type="password" id="reg-password" name="password"
                                placeholder="<?php esc_attr_e( 'Password', 'underscores-theme' ); ?>"
                                required>
                        </div>

                        <div class="form-group text-left">
                            <button class="theme-btn btn-style-one" type="submit" name="submit-form">
                                <?php esc_html_e( 'Register', 'underscores-theme' ); ?>
                            </button>
        
                        </div>

                        <div class="form-group text-left pt-5">
                            <a href="<?= home_url("/signin") ?>" class="btn btn-primary">Already have Account!</a>
                        </div>
                        
                        
                    </form>

                </div>
                <!--End Register Form -->
            </div>

        </div>
    </div>
</div>

<?php
get_footer();