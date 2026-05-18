<?php
/**
 * Template Name: Front Page
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="ads-fixed left">
    <div class="ads-box">
        <span class="close">×</span>
        <p class="badge">Cơ hội tốt</p>
        <h3>SALE</h3>
        <p class="percent">-50%</p>
        <p class="sub">Điện thoại</p>
    </div>
</div>

<div class="ads-fixed right">
    <div class="ads-box">
        <span class="close">×</span>
        <p class="badge">Flash Sale</p>
        <h3>GIẢM</h3>
        <p class="percent">ĐẾN 50%</p>
        <p class="sub">Phụ kiện</p>
    </div>
</div>

<script>
  (function () {
    try {
      document.documentElement.classList.remove('no-js');
      document.documentElement.classList.add('js');
    } catch (e) { /* ignore */ }
  })();
</script>

<div class="wrapper">
    <main class="site-main-custom" role="main" aria-label="<?php echo esc_attr__( 'Trang chủ', 'your-textdomain' ); ?>">

        <section class="hero" aria-labelledby="hero-title">
            
            <aside class="hero-left" aria-label="<?php echo esc_attr__( 'Danh mục sản phẩm', 'your-textdomain' ); ?>">
                <ul class="category-menu" role="menu">
                    <?php
                    $cats = [
                        ['slug' => 'iphone', 'label' => 'iPhone', 'emoji' => '📱'],
                        ['slug' => 'samsung', 'label' => 'Samsung', 'emoji' => '📱'],
                        ['slug' => 'xiaomi', 'label' => 'Xiaomi', 'emoji' => '📱'],
                        ['slug' => 'vivo', 'label' => 'Vivo', 'emoji' => '📱'],
                        ['slug' => 'oppo', 'label' => 'Oppo', 'emoji' => '📱'],
                    ];
                    
                    foreach ( $cats as $cat ) {
                        $term_link = '#';
                        $term = get_term_by( 'slug', $cat['slug'], 'product_cat' );
                        
                        if ( $term && ! is_wp_error( $term ) ) {
                            $term_link = get_term_link( $term );
                        } elseif ( class_exists( 'WooCommerce' ) ) {
                            // Fix: Tạo link fallback chuẩn đến trang cửa hàng kèm tham số lọc
                            $term_link = add_query_arg( 'product_cat', $cat['slug'], get_permalink( wc_get_page_id( 'shop' ) ) );
                        }
                        ?>
                        <li role="menuitem">
                          <a href="<?php echo esc_url( $term_link ); ?>">
                            <span aria-hidden="true"><?php echo wp_kses_post( $cat['emoji'] ); ?></span>
                            <?php echo esc_html( $cat['label'] ); ?>
                          </a>
                        </li>
                    <?php } ?>
                </ul>
            </aside>

            <div class="hero-right">
                <div class="hero-banner" role="region" aria-label="<?php echo esc_attr__( 'Khuyến mãi chính', 'your-textdomain' ); ?>">
                    <h1 id="hero-title"><?php echo esc_html__( 'SALE LỚN MÙA NÀY ✨', 'your-textdomain' ); ?></h1>
                    <p class="hero-sub"><?php echo wp_kses_post( 'Điện thoại chính hãng, giảm tới <strong>30%</strong> — giao nhanh, bảo hành chính hãng.' ); ?></p>
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-buy" aria-label="<?php echo esc_attr__( 'Mua ngay', 'your-textdomain' ); ?>"><?php echo esc_html__( 'Mua ngay', 'your-textdomain' ); ?></a>
                    <?php endif; ?>
                </div>
            </div>

        </section>

        <section class="benefits" aria-label="<?php echo esc_attr__( 'Lợi ích mua hàng', 'your-textdomain' ); ?>">
            <div class="benefit-grid">
                <div class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 7h11v8H3z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M14 10h4l3 3v2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="7.5" cy="17.5" r="1.5" fill="currentColor"/>
                            <circle cx="18.5" cy="17.5" r="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <div class="benefit-body">
                        <div class="benefit-title"><?php echo esc_html__( 'Giao hàng toàn quốc', 'your-textdomain' ); ?></div>
                        <div class="benefit-sub"><?php echo wp_kses_post( 'Miễn phí với đơn trên <strong>3.000.000₫</strong>' ); ?></div>
                    </div>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 3l7 3v5c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-3z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M9.5 12.5l1.8 1.8L15 10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="benefit-body">
                        <div class="benefit-title"><?php echo esc_html__( 'Bảo hành 12 tháng', 'your-textdomain' ); ?></div>
                        <div class="benefit-sub"><?php echo esc_html__( 'Hỗ trợ kỹ thuật chính hãng', 'your-textdomain' ); ?></div>
                    </div>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M21 12v6a2 2 0 0 1-2 2H9" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 12v-6a2 2 0 0 1 2-2h10" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M16 3l4 4-4 4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8 21l-4-4 4-4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="benefit-body">
                        <div class="benefit-title"><?php echo esc_html__( 'Đổi trả 7 ngày', 'your-textdomain' ); ?></div>
                        <div class="benefit-sub"><?php echo esc_html__( 'Đổi mới hoặc hoàn tiền nhanh chóng', 'your-textdomain' ); ?></div>
                    </div>
                </div>

                <div class="benefit-card">
                    <div class="benefit-icon" aria-hidden="true">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="benefit-body">
                        <div class="benefit-title"><?php echo esc_html__( 'Giao nhanh 2h', 'your-textdomain' ); ?></div>
                        <div class="benefit-sub"><?php echo esc_html__( 'Áp dụng khu vực nội thành', 'your-textdomain' ); ?></div>
                    </div>
                </div>
            </div>
        </section>


        <div class="container-wrapper">

    <section class="search-filter-section">
    <div class="search-container">
        <div class="search-main-row">
            <div class="filter-item search-input-group">
                <span class="icon">🔍</span>
                <input type="text" id="keyword" placeholder="Bạn tìm gì hôm nay?">
            </div>

            <div class="filter-item">
                <select id="category">
                    <option value="">Tất cả danh mục</option>
                    <option value="iphone">iPhone</option>
                    <option value="samsung">Samsung</option>
                    <option value="xiaomi">Xiaomi</option>
                    <option value="vivo">Vivo</option>
                    <option value="oppo">Oppo</option>
                </select>
            </div>

            <div class="filter-item price-range-group">
                <input type="number" id="min_price" placeholder="Giá từ">
                <span class="price-sep">-</span>
                <input type="number" id="max_price" placeholder="Đến">
            </div>

            <div class="filter-item">
                <select id="sort">
                    <option value="">Sắp xếp theo</option>
                    <option value="price">Giá thấp đến cao</option>
                    <option value="price-desc">Giá cao xuống thấp</option>
                    <option value="date">Mới nhất</option>
                </select>
            </div>

            <button type="button" id="search-btn" class="search-submit-btn">
                <span>Tìm ngay</span>
            </button>
        </div>
    </div>
</section>

            <section class="product-section" aria-labelledby="new-products">
                <header class="section-header">
                    <h2 id="new-products" class="section-title"><?php echo esc_html__( '🆕 Sản phẩm mới', 'your-textdomain' ); ?></h2>
                </header>
                <div class="product-list">
                    <?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?>
                </div>
            </section>

            <section class="promo" aria-label="<?php echo esc_attr__( 'Flash sale', 'your-textdomain' ); ?>">
                <h2><?php echo esc_html__( '🔥 Flash Sale hôm nay', 'your-textdomain' ); ?></h2>
                <p><?php echo wp_kses_post( 'Giảm tới <strong>30%</strong> cho các mẫu iPhone chọn lọc. Số lượng có hạn.' ); ?></p>
            </section>

            <section class="product-section" aria-labelledby="featured-products">
                <header class="section-header">
                    <h2 id="featured-products" class="section-title"><?php echo esc_html__( '⭐ Sản phẩm nổi bật', 'your-textdomain' ); ?></h2>
                </header>
                <div class="product-list">
                    <?php echo do_shortcode( '[featured_products limit="8" columns="4"]' ); ?>
                </div>
            </section>

            <section class="blog-section" aria-labelledby="news">
                <header class="section-header">
                    <h2 id="news" class="section-title"><?php echo esc_html__( '📰 Tin tức công nghệ', 'your-textdomain' ); ?></h2>
                </header>

                <div class="blog-grid">
                    <?php
                    $query = new WP_Query( array(
                        'post_type'      => 'post',
                        'posts_per_page' => 4,
                        'no_found_rows'  => true,
                    ) );

                    if ( $query->have_posts() ) :
                        while ( $query->have_posts() ) : $query->the_post();
                            $post_id = get_the_ID();
                            $permalink = get_permalink( $post_id );
                            $title = get_the_title( $post_id );
                            $excerpt = wp_trim_words( get_the_excerpt( $post_id ), 18, '...' );
                            ?>
                            <article class="blog-card" role="article">
                                <a class="blog-thumb" href="<?php echo esc_url( $permalink ); ?>">
                                    <?php
                                    if ( has_post_thumbnail( $post_id ) ) {
                                        echo get_the_post_thumbnail( $post_id, 'medium', array( 'loading' => 'lazy', 'alt' => esc_attr( $title ) ) );
                                    } else {
                                        echo '<img src="https://via.placeholder.com/600x400?text=No+image" alt="No image" loading="lazy">';
                                    }
                                    ?>
                                </a>
                                <div class="blog-info">
                                    <div class="meta">
                                        <span class="date"><?php echo esc_html( get_the_date( 'd M Y', $post_id ) ); ?></span>
                                    </div>
                                    <h3 class="blog-title">
                                        <a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $title ); ?></a>
                                    </h3>
                                    <p class="excerpt"><?php echo esc_html( $excerpt ); ?></p>
                                </div>
                            </article>
                        <?php endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <p class="no-post"><?php echo esc_html__( 'Chưa có bài viết nào.', 'your-textdomain' ); ?></p>
                    <?php endif; ?>
                </div>
            </section>

            <section class="cta" aria-label="<?php echo esc_attr__( 'Kêu gọi hành động', 'your-textdomain' ); ?>">
                <h2><?php echo esc_html__( 'Mua ngay hôm nay — Ưu đãi có hạn', 'your-textdomain' ); ?></h2>
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="btn-buy"><?php echo esc_html__( 'Xem sản phẩm', 'your-textdomain' ); ?></a>
                <?php endif; ?>
            </section>

        </div>
    </main>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Đóng quảng cáo
    document.querySelectorAll('.close').forEach(btn => {
        btn.onclick = function() {
            this.closest('.ads-fixed').style.display = 'none';
        }
    });

    // 2. Hàm search (Fix lỗi không chạy khi bấm nút Tìm)
    const searchBtn = document.getElementById('search-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', function() {
            const keyword = document.getElementById('keyword').value;
            const category = document.getElementById('category').value;
            const minPrice = document.getElementById('min_price').value;
            const maxPrice = document.getElementById('max_price').value;
            const sort = document.getElementById('sort').value;

            // Xây dựng URL chuẩn WooCommerce
            let shopUrl = "<?php echo (class_exists('WooCommerce')) ? get_permalink(wc_get_page_id('shop')) : home_url('/'); ?>";
            let queryParams = new URLSearchParams();

            if (keyword) queryParams.set('s', keyword);
            if (category) queryParams.set('product_cat', category);
            if (minPrice) queryParams.set('min_price', minPrice);
            if (maxPrice) queryParams.set('max_price', maxPrice);
            if (sort) queryParams.set('orderby', sort);

            window.location.href = shopUrl + (shopUrl.includes('?') ? '&' : '?') + queryParams.toString();
        });
    }
});
</script>

<?php
get_footer();