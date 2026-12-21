<div class="locations">
    <?php foreach (dn_studios() as $index => $place):
        $address = $place->post_title . ', ' . $place->post_excerpt;
        $region = str_contains($address, 'Hà Nội') ? 'hn' : 'hcm';
        $appointment = add_query_arg('studio', $place->ID, dn_url('dat-lich'));
        $directions = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
        ?>
        <article data-region="<?=esc_attr($region)?>">
            <?=dn_pic($place->ID)?>
            <h3><?=esc_html($place->post_title)?></h3>
            <p><?=esc_html($place->post_excerpt)?></p>
            <p><?=esc_html(wp_strip_all_tags($place->post_content))?></p>
            <div class="showroom-actions">
                <a class="button button-compact" href="<?=esc_url($appointment)?>">Đặt lịch</a>
                <a class="button button-compact" href="<?=esc_url($directions)?>" target="_blank" rel="noopener">Chỉ đường <span class="sr-only">(mở tab mới)</span></a>
            </div>
        </article>
        <?php if (is_front_page() && $index === 2) break; ?>
    <?php endforeach; ?>
</div>
