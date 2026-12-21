<?php
$tailoring_links = [
    'san-pham-may-do' => 'Trang phục',
    'vai-phu-kien-vai' => 'Thư viện vải',
    'dich-vu-may-do' => 'Quy trình may đo',
    'bao-gia-dich-vu-may-do' => 'Báo giá',
    'dong-phuc' => 'Đồng phục',
];
$discovery_links = [
    'bo-suu-tap' => 'Bộ sưu tập',
    'mac-dep' => 'Mặc đẹp',
    'tin-tuc' => 'Tin tức',
    'khach-hang-danh-gia' => 'Khách hàng',
    'da-luu' => 'Mẫu đã lưu',
];
$social_links = [
    'facebook' => ['Facebook', 'https://www.facebook.com/dunniotailor2019/'],
    'tiktok' => ['TikTok', 'https://www.tiktok.com/@dunniotailor_official'],
    'youtube' => ['YouTube', 'https://www.youtube.com/channel/UCOD4AKx9ClMUGw7Par6Z3fw'],
    'instagram' => ['Instagram', 'https://www.instagram.com/dunniotailor/'],
];
$policy_links = [];
foreach ([
    'chinh-sach-quyen-rieng-tu', 'chinh-sach-mua-hang', 'chinh-sach-giao-hang',
    'chinh-sach-bao-hanh-doi-tra', 'chinh-sach-thanh-toan',
] as $slug) {
    $policy = get_page_by_path($slug);
    if ($policy && $policy->post_status === 'publish' && !$policy->post_password) {
        $policy_links[] = $policy;
    }
}
?>
<footer class="site-footer">
    <div class="shell">
        <?php if (!is_page('dat-lich')): ?>
            <section class="appointment-band" aria-labelledby="footer-appointment">
                <h2 id="footer-appointment">Hẹn gặp tại nhà may</h2>
                <a class="button" href="<?=dn_url('dat-lich')?>">Đặt lịch tư vấn</a>
            </section>
        <?php endif; ?>

        <div class="footer-grid">
            <section class="footer-contact" aria-labelledby="footer-contact">
                <a href="<?=dn_url()?>" class="wordmark">
                    <img src="<?=dn_asset('logo.png')?>" alt="Duy Nguyễn – Trang chủ" width="355" height="61" loading="lazy">
                </a>
                <h2 id="footer-contact">Liên hệ</h2>
                <ul class="footer-links">
                    <li><a href="tel:0936664445">093 666 4445</a></li>
                    <li><a href="mailto:Dunniotailor@gmail.com">Dunniotailor@gmail.com</a></li>
                </ul>
            </section>

            <nav aria-labelledby="footer-tailoring">
                <h2 id="footer-tailoring">May đo</h2>
                <ul class="footer-links">
                    <?php foreach ($tailoring_links as $path => $label): ?>
                        <li><a href="<?=dn_url($path)?>"><?=esc_html($label)?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <nav aria-labelledby="footer-discover">
                <h2 id="footer-discover">Khám phá</h2>
                <ul class="footer-links">
                    <?php foreach ($discovery_links as $path => $label): ?>
                        <li><a href="<?=dn_url($path)?>"><?=esc_html($label)?></a></li>
                    <?php endforeach; ?>
                    <li><a href="https://www.vestonduynguyen.com/man/custom-suits/configure/style">Thiết kế 3D</a></li>
                </ul>
            </nav>

            <section class="footer-showrooms" aria-labelledby="footer-showrooms">
                <h2 id="footer-showrooms">Ghé nhà may</h2>
                <p>Hà Nội · TP. Hồ Chí Minh</p>
                <a class="button button-compact" href="<?=dn_url('he-thong-cua-hang')?>">Hệ thống showroom</a>
            </section>
        </div>

        <nav class="footer-social" aria-label="Mạng xã hội">
            <ul class="footer-links">
                <?php foreach ($social_links as $icon => [$label, $url]): ?>
                    <li>
                        <a class="footer-social-link" href="<?=esc_url($url)?>" aria-label="<?=esc_attr($label)?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <use href="#social-<?=esc_attr($icon)?>" width="24" height="24"/>
                            </svg>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="footer-bottom">
            <p>© <?=esc_html(wp_date('Y'))?> Dunnio Tailor</p>
            <?php if ($policy_links): ?>
                <nav aria-label="Chính sách">
                    <ul class="footer-links">
                        <?php foreach ($policy_links as $policy): ?>
                            <li><a href="<?=esc_url(get_permalink($policy))?>"><?=esc_html(get_the_title($policy))?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
