<?php
defined('ABSPATH') || exit;
$first=$items[0]??[];
if ($type==='hero'):
    $slides=[];
    foreach ($items as $item) {
        if (($item['url']??'')==='#collections' && !in_array('looks',$active_types,true)) $item['url']='/bo-suu-tap/';
        $slides[]=['title'=>$item['title']??'','body'=>$item['body']??'','label'=>$item['label']??'','url'=>esc_url_raw(dn_link_url($item['url']??''))];
    }
    $has_motion = count($slides) > 1 || (bool) array_filter($items, 'dn_is_video');
    ?>
    <section class="hero" aria-label="Thời trang Duy Nguyễn" aria-roledescription="Trình chiếu" data-slides="<?=esc_attr(wp_json_encode($slides))?>">
    <div class="campaign-photos">
    <?php foreach ($items as $i=>$item):
        $attrs='class="'.($i?'':'is-current').'" aria-hidden="'.($i?'true':'false').'"';
        if (dn_is_video($item)): ?>
        <video <?=$attrs?> muted loop playsinline preload="metadata" src="<?=esc_url($item['src'])?>" aria-label="<?=esc_attr($item['alt']??'')?>"></video>
        <?php elseif ($item['src']): ?><img <?=$attrs?> src="<?=esc_url($item['src'])?>" fetchpriority="<?=$i?'low':'high'?>" alt="<?=esc_attr($item['alt']??'')?>">
        <?php else: ?><span <?=$attrs?>></span><?php endif;
    endforeach; ?></div>
    <div class="hero-content"><p class="eyebrow"><?=$title?></p>
    <h1 id="hero-heading"><?=esc_html($slides[0]['title'])?></h1>
    <p class="campaign-description"><?=esc_html($slides[0]['body'])?></p>
    <a class="button campaign-link" href="<?=esc_url($slides[0]['url'])?>" <?=!$slides[0]['label'] || !$slides[0]['url']?'hidden':''?>><span><?=esc_html($slides[0]['label'])?></span></a></div>
    <?php if ($has_motion): ?>
        <button type="button" class="campaign-pause" aria-label="Tạm dừng trình chiếu" hidden></button>
    <?php endif; ?>
    </section>
<?php elseif ($type==='process'): ?>
    <section class="tailoring" id="tailoring">
    <div class="tailoring-photo"><img id="process-image" loading="lazy" src="<?=esc_url($first['src']?:dn_asset('cutting.webp'))?>" alt="<?=esc_attr($first['alt']??'')?>"></div>
    <div class="tailoring-copy"><p class="eyebrow"><?=esc_html($row['tag']??'')?></p>
    <h2><?=nl2br($title)?></h2>
    <div class="process-list"><?php foreach ($items as $i=>$item): ?>
    <button type="button" class="process-step <?=$i?'':'is-selected'?>" data-step="<?=$i?>" data-detail="<?=esc_attr($item['body']??'')?>" data-src="<?=esc_url($item['src']?:dn_asset('cutting.webp'))?>" data-alt="<?=esc_attr($item['alt']??'')?>" aria-expanded="<?=$i?'false':'true'?>" aria-controls="process-detail">
    <span><?=sprintf('%02d',$i+1)?></span><span><?=esc_html($item['title']??'')?></span><span aria-hidden="true"><?=$i?'+':'−'?></span></button>
    <?php if (!$i): ?><div id="process-detail" class="process-detail" aria-live="polite"><?=esc_html($item['body']??'')?></div><?php endif; endforeach; ?></div>
    <?php dn_button($row,'button'); ?></div></section>
<?php elseif ($type==='fabrics'): ?>
    <section class="section shell fabrics" id="fabrics"><div class="section-heading"><h2><?=$title?></h2><?php dn_button($row); ?></div>
    <div class="fabric-explorer">
    <div class="fabric-large"><img id="fabric-image" loading="lazy" src="<?=esc_url($first['src']?:dn_asset('wool.webp'))?>" alt="<?=esc_attr($first['alt']??'')?>"><span class="fabric-code" id="fabric-code"><?=esc_html($first['code']??'')?></span></div>
    <div class="fabric-content"><h3 id="fabric-name"><?=esc_html($first['title']??'')?></h3>
    <p id="fabric-description" aria-live="polite"><?=esc_html($first['body']??'')?></p>
    <div class="fabric-tags" id="fabric-tags"><?php foreach (array_filter(explode(',',$first['tags']??'')) as $tag): ?><span><?=esc_html(trim($tag))?></span><?php endforeach; ?></div>
    <p class="swatch-label">Chọn chất liệu</p><div class="swatches" role="group" aria-label="Dòng chất liệu">
    <?php foreach ($items as $i=>$item): ?>
    <button type="button" class="swatch <?=$i?'':'is-selected'?>" data-fabric="<?=esc_attr($item['key']??$i)?>" data-option="<?=esc_attr(wp_json_encode([
        'name'=>$item['title']??'','code'=>$item['code']??'','alt'=>$item['alt']??'','detail'=>$item['body']??'','tags'=>array_values(array_filter(array_map('trim',explode(',',$item['tags']??'')))),'link'=>esc_url_raw(dn_link_url($item['url']??''))
    ]))?>" aria-pressed="<?=$i?'false':'true'?>"><img loading="lazy" src="<?=esc_url($item['src']?:dn_asset('wool.webp'))?>" alt=""><span><?=esc_html($item['tag']??$item['title']??'')?></span></button>
    <?php endforeach; ?></div>
    <a class="text-link" id="fabric-link" href="<?=esc_url(dn_link_url($first['url']??''))?>" <?=empty($first['url'])?'hidden':''?>>Xem mẫu vải <?=dn_icon('arrow')?></a>
    </div></div></section>
<?php elseif ($type==='gallery'): ?>
    <section class="section shell gallery" id="gallery"><div class="section-heading"><h2><?=$title?></h2></div>
    <div class="gallery-grid"><?php foreach ($items as $item): if (!$item['src']) continue; ?>
    <button type="button" class="gallery-image" data-gallery aria-label="Phóng to ảnh <?=esc_attr($item['alt']??'')?>"><?php dn_media($item); ?></button>
    <?php endforeach; ?></div></section>
<?php elseif ($type==='showrooms' || $type==='journal'): ?>
    <section class="shell spread" id="<?=$type?>">
    <div class="section-heading"><h2><?=$title?></h2><?php dn_button($row, $type==='showrooms'?'button button-compact':'text-link'); ?></div>
    <?php if ($type==='showrooms'): get_template_part('studios'); else: ?>
    <div class="stories"><?php foreach(dn_public_posts('post',['numberposts'=>3,'orderby'=>'date','order'=>'DESC']) as $story) dn_story($story); ?></div>
    <?php endif; ?></section>
<?php elseif ($type==='reviews' && dn_reviews()): ?>
    <section class="reviews" id="reviews"><div class="shell reviews-inner">
    <div class="reviews-heading"><h2><?=$title?></h2><?php dn_button($row); ?></div>
    <div class="review-list" id="review-list" role="group" aria-roledescription="Băng chuyền" aria-label="Đánh giá của khách hàng" tabindex="0">
    <?php foreach (dn_reviews() as $review):
                $photo=get_the_post_thumbnail_url($review->ID,'full');
                $name=$review->post_title; ?>
              <article class="review-card">
                <button class="review-photo" type="button" aria-label="Xem ảnh đầy đủ của <?=esc_attr($name)?>" aria-haspopup="dialog" data-full="<?=esc_url($photo)?>">
                  <?=dn_pic($review->ID,'medium')?>
                </button>
                <div class="review-copy">
                  <h3><?=esc_html($name)?></h3>
                  <p><?=esc_html($review->post_excerpt)?></p>
                  <blockquote><?=esc_html(wp_strip_all_tags($review->post_content))?></blockquote>
                </div>
              </article>
            <?php endforeach; ?>
    </div>
    <div class="reviews-footer"><div class="review-pages" role="group" aria-label="Chọn đánh giá"></div>
    <span class="sr-only" id="review-status" role="status" aria-atomic="true"></span></div>
    </div></section>
<?php endif; ?>
