<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="wrapper">
    <main class="site-main-custom">

        <header class="section-header" style="text-align: center; margin-bottom: 30px;">
            <h1 class="section-title" style="display: inline-block;">
                <?php woocommerce_page_title(); ?>
            </h1>
        </header>

        <div class="shop-top-bar">
            <?php
            /**
             * Hook này hiển thị:
             * - Số lượng kết quả (Result count)
             * - Bộ lọc sắp xếp (Sorting dropdown)
             */
            do_action( 'woocommerce_before_shop_loop' );
            ?>
        </div>

        <div class="shop-container">
            <?php if ( woocommerce_product_loop() ) : ?>

                <?php woocommerce_product_loop_start(); ?>

                <?php while ( have_posts() ) : the_post(); ?>
                    <?php wc_get_template_part( 'content', 'product' ); ?>
                <?php endwhile; ?>

                <?php woocommerce_product_loop_end(); ?>

                <div class="shop-pagination">
                    <?php do_action( 'woocommerce_after_shop_loop' ); ?>
                </div>

            <?php else : ?>

                <div class="no-product" style="text-align: center; padding: 60px 20px; background: #fff; border-radius: 16px; border: 1px solid #eef2f7; margin-top: 20px;">
                    <img src="https://cdn-icons-png.flaticon.com/512/2748/2748558.png" alt="Empty" style="width: 80px; margin-bottom: 20px; opacity: 0.5;">
                    <p style="font-size: 16px; color: #64748b; margin-bottom: 20px;">Hiện tại chuyên mục này chưa có sản phẩm nào.</p>
                    <a href="<?php echo esc_url( home_url() ); ?>" class="btn-buy" style="display: inline-block;">
                        Quay về Trang chủ
                    </a>
                </div>

            <?php endif; ?>
        </div>

    </main>
</div>

<?php get_footer(); ?>