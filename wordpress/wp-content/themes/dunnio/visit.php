<?php if(isset($_GET['da-gui'])): ?>
<section class="success"><p class="eyebrow">Dunnio Tailor</p><h1>Đã lưu yêu cầu tư vấn</h1>
<p>Đây là lịch hẹn thử nghiệm trên máy này. Nhà may chưa nhận thông tin và chưa xác nhận lịch.</p>
<a class="button" href="<?=dn_url()?>">Về trang chủ</a></section>
<?php else:
$studio_id=absint($_GET['studio']??0);
$ids=array_slice(array_filter(array_map('absint',explode(',',sanitize_text_field(wp_unslash($_GET['mau']??''))))),0,100);
$items=[];
foreach ($ids as $id) if (get_post_status($id)==='publish' && get_post_type($id)==='product') $items[]=get_the_title($id).' · '.get_post_meta($id,'_sku',true);
?>
<section class="visit">
<div class="visit-image"><?=dn_pic(get_the_ID(),'full')?></div>
<div><p class="eyebrow">Dunnio Tailor</p><h1><?php the_title(); ?></h1><?php the_content(); ?>
<form method="post" action="<?=esc_url(admin_url('admin-post.php'))?>" class="visit-form">
<input type="hidden" name="action" value="dn_visit"><?php wp_nonce_field('dn_visit','dn_token'); ?>
<?php if($items): ?><label class="wide">Mẫu quan tâm<textarea name="selection" rows="2" readonly><?=esc_textarea(implode(', ',$items))?></textarea></label><?php endif; ?>
<label>Họ tên *<input name="client" maxlength="90" required autocomplete="name"></label>
<label>Số điện thoại *<input name="phone" type="tel" required pattern="[+]?[0-9 ]{9,18}" title="Nhập 9 đến 15 chữ số" autocomplete="tel"></label>
<label>Showroom<select name="studio"><option value="0">Chọn sau</option>
<?php foreach(dn_studios() as $place): ?><option value="<?=$place->ID?>" <?php selected($place->ID,$studio_id); ?>><?=esc_html($place->post_title.', '.$place->post_excerpt)?></option><?php endforeach; ?>
</select></label><label>Ngày dự kiến<input type="date" name="day" min="<?=esc_attr(wp_date('Y-m-d'))?>"></label>
<label class="wide">Lời nhắn<textarea rows="2" name="message" maxlength="1500" placeholder="Dịp mặc, giờ đến hoặc yêu cầu khác…"></textarea></label>
<p class="wide note">Bản demo chỉ lưu trên máy này. Vui lòng dùng thông tin giả khi thử nghiệm.</p>
<button class="button wide">Gửi yêu cầu</button>
</form></div></section>
<?php endif; ?>
