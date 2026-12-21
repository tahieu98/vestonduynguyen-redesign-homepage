<?php get_header();
$category=get_queried_object();
$posts_here=$wp_query->posts;
$featured=array_shift($posts_here);
?>
<main id="main" class="shell journal-page">
<?php dn_crumb(); ?>
<header class="journal-title"><h1><?=esc_html($category->name)?></h1>
<nav class="links" aria-label="Chuyên mục"><a href="<?=dn_url('mac-dep')?>" <?=is_category('mac-dep')?'aria-current="page"':''?>>Mặc đẹp</a><a href="<?=dn_url('tin-tuc')?>" <?=is_category('tin-tuc')?'aria-current="page"':''?>>Tin tức</a></nav></header>
<?php if ($category->description): ?><div class="prose"><?=wp_kses_post(category_description())?></div><?php endif;
dn_print_sections($category); ?>
<?php if($featured): ?>
<a class="lead-story" href="<?=esc_url(get_permalink($featured))?>">
<div class="lead-photo"><?=dn_pic($featured->ID,'full')?></div>
<div class="lead-copy"><p class="eyebrow">Bài nổi bật &nbsp; / &nbsp; <?=dn_read($featured->ID)?></p>
<h2><?=esc_html(get_the_title($featured))?></h2>
<p><?=esc_html(get_the_excerpt($featured))?></p>
<span class="text-link">Đọc bài viết <?=dn_icon('arrow')?></span></div></a>
<?php if($posts_here): ?><section class="spread"><h2>Bài viết khác</h2>
<div class="stories"><?php foreach ($posts_here as $entry) dn_story($entry); ?></div></section><?php endif; ?>
<?php the_posts_pagination(['prev_text'=>'Trước','next_text'=>'Sau']); else: ?><p>Chưa có bài viết.</p><?php endif; ?>
<?php dn_related_links($category); ?></main><?php get_footer(); ?>
