<?php
/**
 * Astra Child Theme Functions
 * Developed by Nghi - IUH Student
 */

defined( 'ABSPATH' ) || exit;

/**
 * 1. Setup Theme Support
 */
function astra_child_theme_setup() {
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'astra_child_theme_setup' );

/**
 * 2. Enqueue Styles và Scripts
 */
function astra_child_enqueue_assets() {
    $uri  = get_stylesheet_directory_uri();
    $path = get_stylesheet_directory();

    // Parent & Child Main Styles
    wp_enqueue_style( 'astra-parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'astra-child-style', get_stylesheet_uri(), array( 'astra-parent-style' ), filemtime( $path . '/style.css' ) );

    // Font Awesome 6.5.0
    wp_enqueue_style( 'child-font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css', array(), '6.5.0' );

    // Shop & Category Styles
    if ( class_exists( 'WooCommerce' ) && ( is_shop() || is_product_category() || is_product_tag() || is_post_type_archive( 'product' ) ) ) {
        if ( file_exists( $path . '/assets/css/style-shop.css' ) ) {
            wp_enqueue_style( 'child-shop-style', $uri . '/assets/css/style-shop.css', array( 'astra-child-style' ), filemtime( $path . '/assets/css/style-shop.css' ) );
        }
    }

    // Scripts cho Trang chủ
    if ( is_front_page() && file_exists( $path . '/assets/js/frontpage.js' ) ) {
        wp_enqueue_script( 'child-frontpage-js', $uri . '/assets/js/frontpage.js', array(), filemtime( $path . '/assets/js/frontpage.js' ), true );
    }
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_assets', 25 );

/**
 * 3. WooCommerce Checkout Policy Checkbox
 */
add_action('woocommerce_review_order_before_submit', 'custom_policy_checkbox');
function custom_policy_checkbox() {
    $policy_page = get_page_by_path('chinh-sach-bao-mat');
    $policy_link = $policy_page ? get_permalink($policy_page) : '#';

    echo '<p class="form-row terms">
        <label>
            <input type="checkbox" class="input-checkbox" name="policy_checkbox" id="policy_checkbox" />
            Tôi đồng ý với <a href="'. esc_url($policy_link) .'" target="_blank">chính sách bảo mật</a>
        </label>
    </p>';
}

add_action('woocommerce_checkout_process', 'custom_policy_checkbox_validation');
function custom_policy_checkbox_validation() {
    if ( empty($_POST['policy_checkbox']) ) {
        wc_add_notice('⚠️ Bạn phải đồng ý chính sách trước khi đặt hàng!', 'error');
    }
}

/**
 * 4. Fixed Contact Buttons (Hotline, Zalo, Messenger, Mail)
 */
function astra_child_contact_buttons() {
    ?>
    <div class="contact-fixed-bar">
        <a href="tel:0916991173" class="contact-icon phone" title="Gọi điện">
            <i class="fas fa-phone-alt"></i>
        </a>
        <a href="https://zalo.me/0916991173" target="_blank" class="contact-icon zalo" title="Chat Zalo">
            <i class="fas fa-comment-dots"></i> </a>
        <a href="https://www.facebook.com/anth.bao.19122005/?locale=vi_VN" target="_blank" class="contact-icon messenger" title="Chat Messenger">
            <i class="fab fa-facebook-messenger"></i>
        </a>
        <a href="mailto:lybaonghicms@gmail.com" class="contact-icon email" title="Gửi Email">
            <i class="fas fa-envelope"></i>
        </a>
    </div>
    <?php
}
add_action( 'wp_footer', 'astra_child_contact_buttons' );
/**
 * 5. Hiển thị ô Username riêng biệt trên trang đăng ký (Yêu cầu đồ án)
 */
// Thêm ô nhập Username vào Form đăng ký
add_action( 'woocommerce_register_form_start', 'astra_child_display_username_field' );
function astra_child_display_username_field() {
    ?>
    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
        <label for="reg_username">Tên đăng nhập (Username) <span class="required">*</span></label>
        <input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="reg_username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( $_POST['username'] ) : ''; ?>" required />
    </p>
    <?php
}

// Xử lý lưu dữ liệu Username khi đăng ký
add_filter( 'woocommerce_new_customer_data', 'astra_child_save_username_data' );
function astra_child_save_username_data( $data ) {
    if ( isset( $_POST['username'] ) ) {
        $data['user_login'] = sanitize_user( $_POST['username'] );
    }
    return $data;
}