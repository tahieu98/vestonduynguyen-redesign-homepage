<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/defaults.php';

function dn_meta($object,$key,$default=[]) {
    $kind=$object instanceof WP_Term?'term':'post';
    $id=$object->term_id??$object->ID;
    return metadata_exists($kind,$id,$key)?get_metadata($kind,$id,$key,true):$default;
}
function dn_layout($object) {
    return dn_meta($object,'_dn_layout',dn_layout_defaults($object));
}
function dn_visible_row($row,$now=null) {
    $now=$now??wp_date('Y-m-d\TH:i');
    return empty($row['hidden']) && (empty($row['start']) || $row['start'] <= $now)
        && (empty($row['end']) || $row['end'] > $now);
}
function dn_media_src($row,$post_id=0) {
    if (!empty($row['media'])) return wp_get_attachment_url($row['media'])?:'';
    if (!empty($row['inherit']) && $post_id && has_post_thumbnail($post_id)) return get_the_post_thumbnail_url($post_id,'full');
    if (!empty($row['asset'])) return get_template_directory_uri().'/assets/'.$row['asset'];
    return '';
}
function dn_public_rows($object) {
    $id=$object->ID??0;
    $output=[];
    foreach (dn_layout($object) as $row) {
        if (!dn_visible_row($row)) continue;
        if (isset($row['items'])) {
            $row['items']=array_values(array_filter($row['items'],fn($i)=>dn_visible_row($i)));
            if (!$row['items']) continue;
            foreach ($row['items'] as &$item) {
                if ($row['type']==='hero' && !empty($item['inherit'])) {
                    if (empty($item['title'])) $item['title']=preg_replace('/ cho /u',"\ncho ",get_the_title($id),1);
                    if (empty($item['body'])) $item['body']=wp_strip_all_tags(get_post_field('post_content',$id));
                }
                $item['src']=dn_media_src($item,$id);
            }
            unset($item);
        }
        $row['src']=dn_media_src($row,$id);
        $output[]=$row;
    }
    return $output;
}
function dn_layout_version($obj) {
    return hash('sha256',serialize([dn_layout($obj),dn_meta($obj,'_dn_topics')]));
}
function dn_edit_panel($obj) {
    $term=$obj instanceof WP_Term;
    $home=!$term && $obj->ID===(int)get_option('page_on_front');
    $kind=$term?$obj->taxonomy:$obj->post_type;
    $data=dn_layout($obj);
    $images=[];
    foreach (array_merge(dn_layout_defaults($obj),$data) as $row) foreach (array_merge([$row],$row['items']??[]) as $part) {
        if (!empty($part['media'])) $images[$part['media']]=dn_media_src($part,$obj->ID??0);
        if (!empty($part['asset'])) $images[$part['asset']]=get_template_directory_uri().'/assets/'.$part['asset'];
        if (!empty($part['inherit'])) $images['inherit']=get_the_post_thumbnail_url($obj->ID??0,'full')?:'';
    }
    if (get_current_screen()->base!=='dashboard_page_dn-layout-editor') echo '<p><a class="button" href="'.esc_url(dn_layout_url($obj)).'">Mở trình sửa bố cục riêng</a></p>';
    wp_nonce_field('dn_layout_'.($obj->ID??$obj->term_id),'dn_layout_token',false);
    ?>
    <div class="dn-admin">
    <p>Thêm, sắp xếp và hẹn lịch từng khối. Giờ <?=esc_html(wp_timezone_string())?>. Để trống để hiển thị liên tục. <?=get_current_screen()->base==='dashboard_page_dn-layout-editor'?'Chọn Lưu bố cục sau khi sửa.':'Lưu bằng nút Cập nhật của WordPress.'?></p>
    <?php if ($home): ?><p>Banner đầu tiên dùng tiêu đề, nội dung và ảnh đại diện của trang khi chưa có giá trị thay thế. Banner ở đầu trang nếu đang hiển thị.</p><?php endif; ?>
    <input type="hidden" name="dn_layout_version" value="<?=esc_attr(dn_layout_version($obj))?>">
    <input type="hidden" name="dn_layout" value="<?=esc_attr(wp_json_encode($data))?>">
    <div class="dn-editor" data-defaults="<?=esc_attr(wp_json_encode($home?dn_layout_defaults($obj):[]))?>" data-images="<?=esc_attr(wp_json_encode($images))?>" data-home="<?=(int)$home?>"></div>
    <noscript>Bật JavaScript để chỉnh sửa bố cục.</noscript>
    <?php if (in_array($kind,['post','category','product','product_cat'],true)):
        $seo=dn_meta($obj,'_dn_topics');
        $options=['learn'=>'Tìm hiểu','compare'=>'So sánh và lựa chọn','shop'=>'Tìm mua','care'=>'Sử dụng và bảo quản','visit'=>'Chuẩn bị đến showroom']; ?>
        <details class="dn-topics"><summary>SEO · Mục đích tìm kiếm và liên kết</summary>
        <label>Mục đích <select name="dn_intent"><option value="">Mặc định</option>
        <?php foreach($options as $value=>$label): ?><option value="<?=$value?>" <?=selected($seo['intent']??'',$value,false)?>><?=$label?></option><?php endforeach; ?></select></label>
        <?php if (in_array($kind,['post','category'],true)): ?>
        <p>Chọn danh mục và mẫu thực sự liên quan. Bài viết dùng liên kết của chuyên mục khi chưa có lựa chọn riêng.</p>
        <?php foreach (['terms'=>'Danh mục sản phẩm','products'=>'Mẫu sản phẩm'] as $field=>$label):
            $choices=$field==='terms'?get_terms(['taxonomy'=>'product_cat','hide_empty'=>false]):dn_public_posts('product'); ?>
            <details><summary><?=$label?></summary><div class="dn-choices">
            <?php foreach($choices as $choice): $cid=$choice->term_id??$choice->ID; ?>
            <label><input type="checkbox" name="dn_<?=$field?>[]" value="<?=(int)$cid?>" <?=checked(in_array($cid,$seo[$field]??[]),true,false)?>> <?=esc_html($choice->name??$choice->post_title)?></label>
            <?php endforeach; ?></div></details>
        <?php endforeach; elseif ($kind==='product'): ?>
        <label>Danh mục chính cho breadcrumb <select name="dn_primary"><option value="">Tự chọn cấp sâu nhất</option>
        <?php foreach(wp_get_post_terms($obj->ID,'product_cat') as $cat): ?><option value="<?=$cat->term_id?>" <?=selected($seo['primary']??0,$cat->term_id,false)?>><?=esc_html($cat->name)?></option><?php endforeach; ?></select></label>
        <?php endif; ?></details>
    <?php endif; ?></div>
    <?php
}
add_action('admin_enqueue_scripts',function(){
    $s=get_current_screen();
    if ($s->base!=='dashboard_page_dn-layout-editor' && !(($s->base==='post' && in_array($s->post_type,['page','post','product'])) || ($s->base==='term' && in_array($s->taxonomy,['category','product_cat'])))) return;
    wp_enqueue_media();
    wp_enqueue_style('dn-editor',plugins_url('editor.css',__FILE__),[],filemtime(__DIR__.'/editor.css'));
    wp_enqueue_script('dn-editor',plugins_url('editor.js',__FILE__),['media-editor'],filemtime(__DIR__.'/editor.js'),true);
});
add_action('add_meta_boxes',function(){
    add_meta_box('dn-layout','Duy Nguyễn · Bố cục & lịch hiển thị','dn_edit_panel',['post','page','product'],'normal','high');
});
foreach (['product_cat','category'] as $taxonomy) {
    add_action($taxonomy.'_edit_form_fields',function($term){
        echo '<tr><th>Bố cục & lịch hiển thị</th><td>';
        dn_edit_panel($term);
        echo '</td></tr>';
    });
    add_action('edited_'.$taxonomy,function($id) use ($taxonomy){
        if(current_user_can('edit_term',$id)) dn_save_layout(get_term($id,$taxonomy));
    });
}
add_action('save_post',function($id,$post){
    if (!in_array($post->post_type,['page','post','product'],true) || wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_post',$id)) return;
    dn_save_layout($post);
},20,2);
function dn_clean_row($input,$types,$child=false,$parent='') {
    if (!is_array($input)) throw new InvalidArgumentException();
    $row=[];
    $type=$child?$parent:($input['type']??'');
    if (!$child) {
        if (!in_array($type,$types,true)) throw new InvalidArgumentException();
        $row['type']=$type;
    }
    foreach (['title','alt','body','tag','tags','code','label','key','start','end'] as $key) {
        if (isset($input[$key]) && is_string($input[$key])) $row[$key]=in_array($key,['title','body'])?sanitize_textarea_field($input[$key]):sanitize_text_field($input[$key]);
    }
    foreach (['start','end'] as $key) {
        if (empty($row[$key])) continue;
        $dt=DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$row[$key],wp_timezone());
        if (!$dt || $dt->format('Y-m-d\TH:i')!==$row[$key]) throw new InvalidArgumentException();
    }
    if (!empty($row['start']) && !empty($row['end']) && $row['start'] >= $row['end']) throw new InvalidArgumentException();
    foreach (['hidden','inherit'] as $flag) if (!empty($input[$flag])) $row[$flag]=true;
    if (!empty($input['asset']) && preg_match('/^[a-z0-9-]+\.(webp|mp4)$/D',$input['asset'])) $row['asset']=$input['asset'];
    if (!empty($input['url'])) $row['url']=esc_url_raw($input['url'],['http','https','mailto','tel']);
    if (!empty($input['media'])) {
        $media=absint($input['media']);
        if (get_post_type($media)!=='attachment' || (!wp_attachment_is_image($media) && !(in_array($type,['feature','hero'],true) && wp_attachment_is('video',$media)))) throw new InvalidArgumentException();
        $row['media']=$media;
    }
    if (in_array($input['ratio']??'', ['1/1','3/2','4/5','16/9','9/16','21/9'],true)) $row['ratio']=$input['ratio'];
    if (in_array($input['layout']??'', ['left','right','wide'],true)) $row['layout']=$input['layout'];
    if (!$child && in_array($type,['hero','looks','process','fabrics','gallery','cards','service'],true)) {
        $row['items']=[];
        foreach (($input['items']??[]) as $part) $row['items'][]=dn_clean_row($part,[],true,$type);
    }
    return $row;
}
function dn_save_layout($obj) {
    $id=$obj->ID??$obj->term_id;
    if (!isset($_POST['dn_layout_token'],$_POST['dn_layout']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['dn_layout_token'])),'dn_layout_'.$id)) return;
    if (($_POST['dn_layout_version']??'')!==dn_layout_version($obj)) {
        wp_die('Bố cục đã thay đổi trong cửa sổ khác. Hãy tải lại trước khi lưu.','',['response'=>409,'back_link'=>true]);
    }
    $kind=$obj instanceof WP_Term?'term':'post';
    $types=['feature','cards','service'];
    if ($kind==='post' && $id===(int)get_option('page_on_front')) $types=array_merge($types,['hero','looks','process','fabrics','gallery','reviews','showrooms','journal']);
    try {
        $rows=json_decode(wp_unslash($_POST['dn_layout']),true,12,JSON_THROW_ON_ERROR);
        if (!is_array($rows)) throw new InvalidArgumentException();
        $clean=[];
        $unique=[];
        foreach ($rows as $row) {
            $part=dn_clean_row($row,$types);
            if (!in_array($part['type'],['feature','cards','service'],true)) {
                if (isset($unique[$part['type']]) || ($part['type']==='hero' && $clean)) throw new InvalidArgumentException();
                $unique[$part['type']]=true;
            }
            $clean[]=$part;
        }
    } catch (Throwable $e) {
        wp_die('Không lưu bố cục. Kiểm tra dữ liệu, loại tệp và thời gian kết thúc sau thời gian bắt đầu.','',['response'=>400,'back_link'=>true]);
    }
    update_metadata($kind,$id,'_dn_layout',wp_slash($clean));
    if (isset($_POST['dn_intent'])) {
        $intent=sanitize_key($_POST['dn_intent']);
        $seo=['intent'=>in_array($intent,['learn','compare','shop','care','visit'])?$intent:'','primary'=>absint($_POST['dn_primary']??0)];
        foreach(['products','terms'] as $field) $seo[$field]=array_values(array_unique(array_map('absint',(array)($_POST['dn_'.$field]??[]))));
        update_metadata($kind,$id,'_dn_topics',$seo);
    }
}
