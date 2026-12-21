<?php
defined('ABSPATH') || exit;

function dn_link_url($raw) {
    if (!$raw) return '';
    if (preg_match('~^/([^/]+)/?$~D',$raw,$m) && ($term=get_term_by('slug',$m[1],'product_cat'))) return get_term_link($term);
    return $raw[0]==='/'?home_url($raw):$raw;
}
function dn_button($row,$class='text-link') {
    if (empty($row['url']) || empty($row['label'])) return;
    echo '<a class="'.esc_attr($class).'" href="'.esc_url(dn_link_url($row['url'])).'">'.esc_html($row['label']).'</a>';
}
function dn_is_video($row) {
    return !empty($row['media'])?wp_attachment_is('video',$row['media']):str_ends_with($row['src']??'','.mp4');
}
function dn_media($item) {
    if (!$item['src']) return;
    $src=esc_url($item['src']);
    $alt=esc_attr($item['alt']??$item['title']??'');
    if (dn_is_video($item)) {
        $poster=empty($item['media']) && ($item['asset']??'')==='design-3d.mp4'?' poster="'.dn_asset('suit-preview.webp').'"':'';
        echo '<video src="'.$src.'" aria-label="'.$alt.'" controls playsinline preload="metadata"'.$poster.'></video>';
    } else echo '<img src="'.$src.'" alt="'.$alt.'" loading="lazy">';
}
function dn_print_sections($object,$wrap=false) {
    if ($object instanceof WP_Post && post_password_required($object)) return;
    $layout=dn_public_rows($object);
    $active_types=array_column($layout,'type');
    foreach ($layout as $row) {
        $type=$row['type'];
        $items=$row['items']??[];
        $title=esc_html($row['title']??'');
        $shell=$wrap?' shell':'';
        if ($type==='feature'): ?>
        <section class="dn-feature<?=$shell?> dn-<?=esc_attr($row['layout']??'left')?> <?=$row['src']?'has-frame':''?>">
        <?php if ($row['src']): ?><div class="dn-frame" style="aspect-ratio:<?=esc_attr($row['ratio']??'16/9')?>"><?php dn_media($row); ?></div><?php endif; ?>
        <div class="dn-copy">
        <?php if (!empty($row['tag'])): ?><p class="eyebrow"><?=esc_html($row['tag'])?></p><?php endif; ?>
        <?php if ($title): ?><h2><?=nl2br($title)?></h2><?php endif; ?>
        <?php if (!empty($row['body'])): ?><div class="prose"><?=wpautop(esc_html($row['body']))?></div><?php endif; ?>
        <?php dn_button($row,'button'); ?></div>
        </section>
        <?php elseif ($type==='service'): ?>
        <section class="dn-steps<?=$shell?>"><?php if ($title): ?><h2><?=$title?></h2><?php endif; ?>
        <div class="service <?=$row['src']?'':'dn-no-image'?>"><?php dn_media($row); ?><div>
        <?php foreach ($items as $i=>$item): ?><div><p class="eyebrow"><?=sprintf('%02d',$i+1)?></p><h2><?=esc_html($item['title']??'')?></h2><p><?=nl2br(esc_html($item['body']??''))?></p></div><?php endforeach; ?>
        </div></div></section>
        <?php elseif ($type==='cards' || $type==='looks'): ?>
        <section class="section collections<?=$shell?>" <?=$type==='looks'?'id="collections"':''?>>
        <?php if ($title || $type==='looks'): ?><div class="section-heading"><h2><?=$title?></h2>
        <?php if ($type==='looks' && count($items)>1): ?>
        <div class="filters" role="group" aria-label="Lọc theo phong cách">
        <button type="button" class="filter is-selected" data-filter="all" aria-pressed="true">Tất cả</button>
        <?php foreach ($items as $i=>$item): ?><button type="button" class="filter" data-filter="<?=esc_attr($item['key']??$i)?>" aria-pressed="false"><?=esc_html(($item['tag']??'')?:($item['title']??''))?></button><?php endforeach; ?></div>
        <?php endif; ?></div><?php endif; ?>
        <div class="collection-grid" <?=$type==='looks'?'id="collection-grid"':''?>>
        <?php foreach ($items as $i=>$item): $url=dn_link_url($item['url']??''); ?>
        <article class="collection-card" data-category="<?=esc_attr($item['key']??$i)?>">
        <?php if ($url): ?><a href="<?=esc_url($url)?>"><?php endif; ?>
        <?php if ($item['src']): ?><div class="collection-image"><?php dn_media($item); ?></div><?php endif; ?>
        <div class="card-caption"><h3><?=esc_html($item['title']??'')?></h3>
        <p><?=esc_html($item['body']??'')?></p>
        <?php if ($url && !empty($item['label'])): ?><span class="text-link"><?=esc_html($item['label'])?> <?=dn_icon('arrow')?></span><?php endif; ?>
        </div><?php if ($url): ?></a><?php endif; ?></article>
        <?php endforeach; ?></div>
        <?php if ($type==='looks'): ?><div class="dn-collection-foot"><?php dn_button($row); ?></div><?php endif; ?>
        </section>
        <?php elseif (is_front_page()):
            require __DIR__.'/home-section.php';
        endif;
    }
}
function dn_related_links($obj) {
    $links=dn_related($obj);
    if (!$links) return;
    ?>
    <aside class="dn-related" aria-label="Khám phá thêm"><p class="eyebrow">Khám phá thêm</p>
    <div><?php foreach ($links as $item): ?><a class="text-link" href="<?=esc_url(dn_object_url($item))?>"><?=esc_html($item->name??$item->post_title)?> <?=dn_icon('arrow')?></a><?php endforeach; ?></div></aside>
    <?php
}
