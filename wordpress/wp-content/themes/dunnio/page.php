<?php
if(is_page(['san-pham-may-do','vai-phu-kien-vai'])) { require __DIR__.'/catalog.php'; return; }
get_header();the_post();
$slug=get_post_field('post_name');
?>
<main id="main" class="shell inner">
<?php dn_crumb(get_the_title()); ?>
<?php if(is_page('dat-lich')): get_template_part('visit');
else: ?>
<header class="page-top"><h1><?php the_title(); ?></h1><?php the_content(); ?></header>
<?php if(is_page('he-thong-cua-hang')): ?>
<div class="links region-tabs"><button data-city="all" aria-pressed="true">Tất cả</button><button data-city="hn" aria-pressed="false">Hà Nội</button><button data-city="hcm" aria-pressed="false">TP. Hồ Chí Minh</button></div>
<?php get_template_part('studios'); elseif(is_page('da-luu')): ?>
<div class="pieces" id="saved"><?php
$chosen=array_slice(array_filter(array_map('absint',explode(',',sanitize_text_field(wp_unslash($_GET['ids']??''))))),0,100);
if($chosen) foreach(get_posts(['post_type'=>'product','post__in'=>$chosen,'numberposts'=>100,'orderby'=>'post__in']) as $picked) dn_card($picked); ?></div>
<div class="empty" id="none-saved" hidden><h3>Danh sách của bạn đang trống</h3><a class="text-link" href="<?=dn_url('san-pham-may-do')?>">Khám phá các mẫu <?=dn_icon('arrow')?></a></div>
<a class="button" id="book-saved" href="<?=dn_url('dat-lich')?>">Tư vấn các mẫu đã lưu</a>
<?php elseif(is_page('khach-hang-danh-gia')): ?>
<div class="stories"><?php foreach(dn_reviews() as $review): ?>
<article class="customer">
<a href="<?=esc_url(get_the_post_thumbnail_url($review->ID,'full'))?>"><?=dn_pic($review->ID,'medium_large')?></a>
<div><h3><?=esc_html($review->post_title)?></h3><p><?=esc_html($review->post_excerpt)?></p>
<blockquote><?=esc_html(wp_strip_all_tags($review->post_content))?></blockquote></div>
</article>
<?php endforeach; ?></div>
<?php endif; endif;
dn_print_sections(get_queried_object()); ?>
</main><?php get_footer(); ?>
