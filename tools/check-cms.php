<?php
// Read-only checks against local bootstrap. No content is saved.
if (PHP_SAPI!=='cli') exit;
$_SERVER['HTTP_HOST']='vestonduynguyen-redesign-web-local.test';
$_SERVER['REQUEST_URI']='/';
$_SERVER['REQUEST_METHOD']='GET';
require dirname(__DIR__).'/wordpress/wp-load.php';
function dn_test_expect($ok,$message) {
    if (!$ok) throw new RuntimeException($message);
}
dn_test_expect(wp_get_environment_type()==='local' && !get_option('blog_public'),'Check indexing settings');
$now='2026-12-20T12:00';
$test=['start'=>$now,'end'=>'2026-12-20T13:00'];
dn_test_expect(dn_visible_row($test,$now),'Start inclusive');
dn_test_expect(!dn_visible_row($test,$test['end']),'End exclusive');
dn_test_expect(!dn_visible_row($test,'2026-12-20T11:59'),'Future');
dn_test_expect(!dn_visible_row(['hidden'=>true],$now),'Hidden');
dn_test_expect(dn_visible_row([],$now),'Default visible');
foreach ([['end'=>$now,'start'=>$now],['start'=>'2026-02-31T00:00'],['start'=>'2026-12-25T11:00','end'=>$now]] as $bad) {
    try {
        dn_clean_row($bad+['type'=>'feature'],['feature']);
        throw new RuntimeException('Bad date accepted');
    } catch (InvalidArgumentException $e) {}
}
$front=get_post(get_option('page_on_front'));
$defaults=dn_layout_defaults($front);
foreach ($defaults as $row) dn_clean_row($row,array_column($defaults,'type'));
dn_test_expect(!current_user_can('edit_post',$front->ID),'Anonymous editor');
dn_test_expect(!current_user_can('edit_term',18),'Anonymous term access');
$protected=clone $front;
$protected->post_type='post';
$protected->post_password='test-only';
dn_test_expect(!dn_safe_entity($protected),'Password protected record');
$protected->post_password='';
$protected->post_status='draft';
dn_test_expect(!dn_safe_entity($protected),'Draft record');
foreach (dn_graph_feed() as $row) {
    dn_test_expect(in_array($row['type'],['product','product_cat','post','category'],true),'Wrong record type');
    dn_test_expect(dn_safe_entity(dn_entity_lookup($row['key'])),'Nonpublic record');
    $row['hash']='changed';
    dn_test_expect(!dn_matches($row),'Outdated edge');
}
foreach(['dat-lich','san-pham-may-do','vai-phu-kien-vai','mac-dep','tin-tuc','wp-admin','feed','shop'] as $slug) {
    dn_test_expect(!isset(dn_routes()['product'][$slug]) && !isset(dn_routes()['category'][$slug]),'Reserved route');
}
echo "Schedule, layout defaults, anonymous access, graph exclusions, stale data and route checks passed\n";
