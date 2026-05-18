<?php
/**
 * Template Name: Trang Blog (Tin Tức)
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="wrapper">
    <main class="site-main-custom">

        <header class="section-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="section-title" style="display: inline-block;">
                <?php echo esc_html__( '📰 Tin tức công nghệ', 'your-textdomain' ); ?>
            </h1>
            <p style="color: #64748b; margin-top: 10px;">Cập nhật những thông tin mới nhất về thị trường di động</p>
        </header>

        <div class="blog-grid">
            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>
                    <?php
                    $post_id   = get_the_ID();
                    $permalink = get_permalink();
                    $title     = get_the_title();
                    $excerpt   = wp_trim_words( get_the_excerpt(), 18, '...' );
                    ?>

                    <article class="blog-card">
                        <a class="blog-thumb" href="<?php echo esc_url( $permalink ); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium', [
                                    'loading' => 'lazy',
                                    'alt' => esc_attr( $title )
                                ] ); ?>
                            <?php else : ?>
                                <img src="https://via.placeholder.com/600x400?text=No+image" 
                                     alt="<?php esc_attr_e( 'No image', 'your-textdomain' ); ?>" 
                                     loading="lazy">
                            <?php endif; ?>
                        </a>

                        <div class="blog-info">
                            <div class="meta">
                                <span class="date">
                                    <i class="far fa-calendar-alt"></i> <?php echo esc_html( get_the_date() ); ?>
                                </span>
                            </div>

                            <h3 class="blog-title">
                                <a href="<?php echo esc_url( $permalink ); ?>">
                                    <?php echo esc_html( $title ); ?>
                                </a>
                            </h3>

                            <p class="excerpt">
                                <?php echo esc_html( $excerpt ); ?>
                            </p>

                            <a href="<?php echo esc_url( $permalink ); ?>" class="read-more">
                                Xem chi tiết <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p class="no-post" style="text-align: center; width: 100%; padding: 40px;">
                    <?php echo esc_html__( 'Chưa có bài viết nào.', 'your-textdomain' ); ?>
                </p>
            <?php endif; ?>
        </div>

        <div class="pagination-wrapper">
            <?php 
            the_posts_pagination([
                'mid_size'  => 2,
                'prev_text' => '<i class="fas fa-chevron-left"></i>',
                'next_text' => '<i class="fas fa-chevron-right"></i>',
            ]); 
            ?>
        </div>

    </main>
</div>

<?php get_footer(); ?>
