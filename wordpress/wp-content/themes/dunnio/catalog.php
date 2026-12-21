<?php
get_header();
$current=is_tax('product_cat')?get_queried_object():get_term_by('slug',is_page('vai-phu-kien-vai')?'vai-phu-kien-vai':'san-pham-may-do','product_cat');
$ancestors=dn_ancestors($current);
$parent=$ancestors[0]??$current;
$fabric=$parent->slug==='vai-phu-kien-vai';
$children=get_terms(['taxonomy'=>'product_cat','child_of'=>$parent->term_id,'hide_empty'=>false,'orderby'=>'term_id']);
$products=dn_catalog_items($current);
$colors=array_unique(array_filter(array_map(fn($item)=>get_post_meta($item->ID,'Màu sắc',true),$products)));
$art=['vest-nam'=>'tailoring','vest-cuoi'=>'formal','so-mi-nam'=>'measure','quan-nam'=>'work','ao-polothun'=>'collection','ao-khoac-ngoai'=>'business','linen'=>'linen-suit','vai-so-mi'=>'bamboo','datweed'=>'tweed','kaki-denim'=>'denim'];
$hero=wp_get_attachment_image_url((int)get_term_meta($current->term_id,'thumbnail_id',true),'large')?:dn_asset(($art[$current->slug]??($fabric?'cutting':'tailoring')).'.webp');
$desc=$current->description?:(is_page()?get_post_field('post_content',get_queried_object_id()):'');
?>
<main id="main" class="catalog <?= $fabric?'cloth':'suits' ?>">
<div class="shell"><?php dn_crumb(); ?></div>
<section class="shell banner">
<div><p class="eyebrow"><?= $fabric?'Thư viện chất liệu':'Dunnio Tailor' ?></p>
<h1><?=esc_html($current->name)?></h1>
<p><?=esc_html(wp_strip_all_tags($desc))?></p></div>
<img class="cat-<?=esc_attr($current->slug)?>" src="<?=esc_url($hero)?>" alt="" fetchpriority="high">
</section>
<?php if(is_page()) dn_print_sections(get_queried_object(),true);
dn_print_sections($current,true); ?>
<section class="shell results" aria-label="Danh mục sản phẩm">
<nav class="categories" aria-label="Chọn danh mục">
<?php foreach(array_merge([$parent],$children) as $term): ?>
<a href="<?=esc_url(get_term_link($term))?>" <?=$term->term_id===$current->term_id?'aria-current="page"':''?>><?=esc_html($term->parent?$term->name:'Tất cả')?></a>
<?php endforeach; ?></nav>
<div class="tools">
<button data-open="filters"><?=dn_icon('filters')?> Bộ lọc <span id="filter-count"></span></button>
<span id="amount" role="status"><?=count($products)?> mẫu</span>
<label><span>Sắp xếp</span><select id="order" aria-label="Sắp xếp"><option value="default">Đề xuất</option><option value="az">Tên A – Z</option><option value="za">Tên Z – A</option></select></label>
</div>
<dialog class="panel right" id="filters" aria-label="Bộ lọc"><div class="panel-inner">
<button data-close aria-label="Đóng bộ lọc"><?=dn_icon('close')?></button>
<h2>Bộ lọc</h2>
<form id="filter-form"><fieldset><legend>Màu sắc</legend>
<?php foreach($colors as $color): ?><label><input type="checkbox" name="color" value="<?=esc_attr($color)?>"><?=esc_html($color)?></label><?php endforeach; ?></fieldset>
<label for="query">Tên hoặc mã mẫu</label><input type="search" placeholder="Tìm trong danh mục" id="query" name="q">
<button class="button full" type="submit">Xem kết quả</button>
<button type="reset" class="text-link">Xóa bộ lọc</button></form>
</div></dialog>
<div class="pieces" id="grid"><?php foreach($products as $product_post) dn_card($product_post); ?></div>
<div class="empty" id="empty" hidden><h3>Chưa tìm thấy mẫu phù hợp</h3><button class="text-link" data-clear>Hiện tất cả mẫu</button></div>
</section>
<div class="shell"><?php dn_related_links($current); ?></div></main>
<?php get_footer(); ?>
