<?php get_header(); ?>
<main id="main" class="shell inner">
<?php dn_crumb('Tìm kiếm'); ?>
<h1>Kết quả tìm kiếm</h1>
<form class="finder" action="<?=dn_url()?>"><input type="search" aria-label="Từ khóa" name="s" value="<?=esc_attr(get_search_query(false))?>" required><button aria-label="Tìm"><?=dn_icon('search')?></button></form>
<?php
$word=get_search_query(false);
$matches=dn_public_posts('product',['s'=>$word,'numberposts'=>-1,'fields'=>'ids']);
$sku=dn_public_posts('product',['numberposts'=>-1,'fields'=>'ids','meta_query'=>[['key'=>'_sku','value'=>$word,'compare'=>'LIKE']]]);
$ids=array_unique(array_merge($matches,$sku));
$articles=get_posts(['has_password'=>false,'post_type'=>['post','page'],'s'=>$word,'numberposts'=>-1]);
if($ids): ?><section><h2>Trang phục & chất liệu</h2><div class="pieces"><?php foreach($ids as $id) dn_card(get_post($id)); ?></div></section><?php endif; ?>
<?php if($articles): ?><section class="spread"><h2>Bài viết và dịch vụ</h2><div class="stories"><?php foreach($articles as $entry) dn_story($entry); ?></div></section>
<?php endif; if(!$ids&&!$articles): ?><div class="empty"><h2>Chưa có kết quả phù hợp</h2><a class="text-link" href="<?=dn_url('san-pham-may-do')?>">Xem danh mục <?=dn_icon('arrow')?></a></div><?php endif; ?>
</main><?php get_footer(); ?>

