<!doctype html>
<html lang="vi">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="<?=dn_asset('logo.png')?>">
<link rel="preload" href="<?=dn_asset('afacad/Afacad-Variable.woff2')?>" as="font" type="font/woff2" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class('dunnio-site'); ?> data-assets="<?=dn_asset('')?>" data-visit="<?=dn_url('dat-lich')?>">
<?php wp_body_open(); get_template_part('symbols'); ?>
<a class="skip-link" href="#main">Chuyển đến nội dung</a>
<header class="mast <?=!empty($args['hero'])?'over':''?>">
<div class="shell mast-inner">
<button class="hamb" data-open="directory" aria-label="Mở menu"><?=dn_icon('menu')?></button>
<a href="<?=dn_url()?>" class="wordmark" aria-label="Duy Nguyễn – Trang chủ"><img width="355" height="61" alt="Duy Nguyễn" src="<?=dn_asset('logo.png')?>"></a>
<nav aria-label="Điều hướng chính"><?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'fallback_cb'=>false]); ?></nav>
<div class="utilities">
<button data-open="finder" aria-label="Tìm kiếm"><?=dn_icon('search')?></button>
<a class="saved-link" href="<?=dn_url('da-luu')?>" aria-label="Mẫu đã lưu"><?=dn_icon('heart')?><span data-count hidden></span></a>
<a class="button appointment" href="<?=dn_url('dat-lich')?>" aria-label="Đặt lịch hẹn"><?=dn_icon('calendar')?><span>Đặt lịch hẹn</span></a>
</div>
</div>
</header>
<dialog id="directory" class="panel" aria-label="Menu">
<div class="panel-inner"><button data-close aria-label="Đóng menu"><?=dn_icon('close')?></button>
<p class="eyebrow">Dunnio Tailor</p>
<?php wp_nav_menu(['theme_location'=>'primary','container'=>'nav','fallback_cb'=>false]); ?>
<div class="sub-menu-links">
<a href="<?=esc_url(dn_link_url('/vest-nam/'))?>">Vest nam</a>
<a href="<?=esc_url(dn_link_url('/tuytsi-wool/'))?>">Tuytsi / Wool</a>
<a href="<?=dn_url('dich-vu-may-do')?>">Dịch vụ may đo</a>
<a href="<?=dn_url('da-luu')?>">Mẫu đã lưu</a>
<a href="<?=dn_url('tin-tuc')?>">Tin tức</a>
</div>
<a class="button" href="<?=dn_url('dat-lich')?>">Đặt lịch tư vấn</a>
</div></dialog>
<dialog id="finder" class="modal" aria-label="Tìm kiếm"><div class="panel-inner">
<button data-close aria-label="Đóng tìm kiếm"><?=dn_icon('close')?></button>
<h2>Tìm kiếm</h2>
<form class="finder" action="<?=dn_url()?>"><input type="search" name="s" required autofocus aria-label="Từ khóa" placeholder="Tên mẫu, mã vải, bài viết…" value="<?=esc_attr(get_search_query(false))?>"><button aria-label="Tìm"><?=dn_icon('search')?></button></form>
<p class="eyebrow">Gợi ý</p>
<div class="sub-menu-links">
<a href="<?=esc_url(dn_link_url('/vest-nam/'))?>">Vest nam</a><a href="<?=esc_url(dn_link_url('/vest-cuoi/'))?>">Vest cưới</a>
<a href="<?=esc_url(dn_link_url('/tuytsi-wool/'))?>">Tuytsi / Wool</a><a href="<?=dn_url('mac-dep')?>">Mặc đẹp</a></div>
</div></dialog>
<div class="notice" role="status" hidden></div>
