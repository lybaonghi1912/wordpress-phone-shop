<?php
/**
 * Template Name: Trang Liên Hệ
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="wrapper">
    <main class="site-main-custom">
        <header class="section-header" style="text-align: center; margin-bottom: 40px;">
            <h1 class="section-title" style="display: inline-block;"><?php the_title(); ?></h1>
            <p style="color: #64748b; margin-top: 10px;">Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn 24/7</p>
        </header>

        <div class="contact-split-box">
            
            <div class="contact-side-info">
                <div class="decor-circle circle-1"></div>
                <div class="decor-circle circle-2"></div>

                <div class="info-content-wrap">
                    <h3>Thông tin liên hệ</h3>
                    <p>Hãy liên hệ với chúng tôi để trải nghiệm dịch vụ tuyệt vời nhất từ Shop Điện Thoại 247.</p>
                    
                    <ul class="info-list-pro">
                        <li>
                            <i class="fas fa-map-marker-alt"></i> 
                            <span>12 Nguyễn Văn Bảo, Phường 4, Gò Vấp, TP.HCM</span>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i> 
                            <span>0916.991.173</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i> 
                            <span>support@shopdienthoai247.com</span>
                        </li>
                    </ul>

                    <div class="map-box">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.9252390886634!2d106.6849493148227!3d10.817028192293414!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x317528e195f816b7%3A0xfb5c0101490d88ce!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBDw7RuZyBuZ2hp4buHcCBUUC5IQ00!5e0!3m2!1svi!2s!4v1712845831201!5m2!1svi!2s" width="100%" height="220" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="contact-side-form">
                <h3>Gửi tin nhắn cho chúng tôi</h3>
                
                <form action="#" method="post" class="custom-form-pro">
                    <div class="form-group">
                        <label for="c_name">Họ và tên *</label>
                        <input type="text" id="c_name" name="c_name" placeholder="Nguyễn Văn A" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="c_email">Email liên hệ *</label>
                        <input type="email" id="c_email" name="c_email" placeholder="email@cuaban.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="c_phone">Số điện thoại</label>
                        <input type="text" id="c_phone" name="c_phone" placeholder="09xx xxx xxx">
                    </div>
                    
                    <div class="form-group">
                        <label for="c_message">Nội dung cần hỗ trợ *</label>
                        <textarea id="c_message" name="c_message" rows="4" placeholder="Nhập nội dung bạn cần hỗ trợ..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit-pro">
                        <i class="fas fa-paper-plane"></i> Gửi ngay
                    </button>
                </form>
            </div>
        </div>
    </main>
</div>

<?php
get_footer();