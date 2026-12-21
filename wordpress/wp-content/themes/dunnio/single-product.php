<?php
get_header();
the_post();
$id=get_the_ID();
$item=wc_get_product($id);
$term=dn_category($id);
$iscloth=$term && (dn_ancestors($term)[0]??$term)->slug==='vai-phu-kien-vai';
$other=dn_public_posts('product',['post__not_in'=>[$id],'product_cat'=>$term?->slug??'','numberposts'=>4,'orderby'=>'menu_order','order'=>'ASC']);
$photos=array_filter(array_merge([$item->get_image_id()],$item->get_gallery_image_ids()));
?>
<main id="main" class="shell">
<?php dn_crumb(); ?>
<section class="detail">
<div><button data-open="zoom" class="enlarge" aria-label="Phóng to ảnh"><?=dn_pic($id,'full')?><span>＋</span></button>
<?php if(count($photos)>1): ?><div class="photo-strip"><?php foreach($photos as $photo): ?>
<button data-photo-src="<?=esc_url(wp_get_attachment_image_url($photo,'full'))?>"><?=wp_get_attachment_image($photo,'thumbnail')?></button>
<?php endforeach; ?></div><?php endif; ?></div>
<div class="description">
<p class="eyebrow"><?=esc_html($term?->name)?></p>
<h1><?php the_title(); ?></h1>
<p class="sku">Mã mẫu &nbsp; <?=esc_html($item->get_sku())?></p>
<p><?=esc_html($item->get_short_description())?></p>
<dl><dt>Màu sắc</dt><dd><?=esc_html(get_post_meta($id,'Màu sắc',true)?:'Xem mẫu tại showroom')?></dd>
<dt>Giá</dt><dd><?=$item->get_price()!==''?wp_kses_post($item->get_price_html()):'Liên hệ tư vấn'?></dd></dl>
<div class="product-actions"><a class="button" href="<?=esc_url(add_query_arg('mau',$id,dn_url('dat-lich')))?>">Đặt lịch <?=$iscloth?'xem vải':'tư vấn'?></a><?=dn_heart($id)?></div>
<details open><summary><?=$iscloth?'Cách xem mẫu vải':'Gợi ý khi thử đồ'?></summary><?php the_content(); ?></details>
<details><summary>Đến showroom</summary><p>Ghi lại mã mẫu và mang theo trang phục muốn phối cùng. Màu trên màn hình có thể khác với chất liệu thật.</p><a class="button button-compact" href="<?=dn_url('he-thong-cua-hang')?>">Tìm showroom</a></details>
</div></section>
<dialog id="zoom"><button data-close aria-label="Đóng ảnh"><?=dn_icon('close')?></button><?=dn_pic($id,'full')?></dialog>
<?php dn_print_sections(get_queried_object()); dn_related_links(get_queried_object()); ?>
<?php if ($other): ?><section class="spread"><h2>Có thể bạn sẽ thích</h2>
<div class="pieces"><?php foreach($other as $similar) dn_card($similar); ?></div></section><?php endif; ?>
</main><?php get_footer(); ?>
