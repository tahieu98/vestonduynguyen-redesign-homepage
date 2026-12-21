<?php get_header(); the_post();
$id=get_the_ID();
$category=dn_primary_term($id,'category');
$related=dn_public_posts('post',['numberposts'=>3,'orderby'=>'date','order'=>'DESC','category'=>$category?->term_id??0,'post__not_in'=>[$id]]);
$outline=[];
$article=preg_replace_callback('/<h2\b([^>]*)>(.*?)<\/h2>/is',function($m)use(&$outline){
    $attrs=$m[1];
    $anchor='phan-'.(count($outline)+1);
    if(preg_match('/\bid=["\']([^"\']+)["\']/i',$attrs,$existing)) $anchor=$existing[1];
    else $attrs.=' id="'.$anchor.'"';
    $outline[$anchor]=wp_strip_all_tags($m[2]);
    return '<h2'.$attrs.'>'.$m[2].'</h2>';
},apply_filters('the_content',get_the_content()));
?>
<main id="main" class="shell reading">
<?php dn_crumb(); ?>
<article>
<header class="article-head"><p class="eyebrow"><?=esc_html($category?->name)?> &nbsp; / &nbsp; <?=esc_html(get_the_date('d.m.Y'))?> &nbsp; / &nbsp; <?=dn_read($id)?></p>
<h1><?php the_title(); ?></h1>
<?php if(has_excerpt()): ?><p><?=esc_html(get_the_excerpt())?></p><?php endif; ?></header>
<div class="cover"><?=dn_pic($id,'full')?></div>
<div class="reader">
<aside><nav aria-label="Mục lục"><?php if($outline): ?><p class="eyebrow">Trong bài viết</p>
<?php foreach ($outline as $anchor=>$label): ?><a href="#<?=esc_attr($anchor)?>"><?=esc_html($label)?></a><?php endforeach; endif; ?>
<button class="text-link" id="copy">Sao chép liên kết</button></nav></aside>
<div class="prose"><?=$article?>
</div></div>
</article>
<?php dn_print_sections(get_queried_object()); dn_related_links(get_queried_object()); ?>
<?php if($related): ?><section class="spread"><h2>Đọc tiếp</h2><div class="stories"><?php foreach($related as $story) dn_story($story); ?></div></section><?php endif; ?>
</main>
<div class="progress" aria-hidden="true"></div>
<?php get_footer(); ?>
