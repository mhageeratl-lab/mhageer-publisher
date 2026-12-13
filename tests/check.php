<?php
namespace { function get_post_thumbnail_id($post) { return 0; } }
namespace Mhageer\Publisher {
if (PHP_SAPI !== 'cli') exit;
define('ABSPATH', '/');
function add_action($key, $callback) { $GLOBALS['hooks'][$key]=$callback; }
function current_user_can(...$args) { return $GLOBALS['allowed']; }
function wp_is_post_autosave($id) { return false; }
function wp_is_post_revision($id) { return false; }
function wp_unslash($s) { return $s; }
function wp_verify_nonce($token,$action) { return $token==='ok' && $action==='mhp_date_7'; }
function update_post_meta($id,$key,$value) { $GLOBALS['stored']=$value; }
function delete_post_meta($id,$key) { $GLOBALS['stored']=null; }
require dirname(__DIR__).'/mhageer-publisher.php';
function check($value,$expected) {
    static $n=0;
    $n++;
    if ($value!==$expected) throw new \Exception("Failed check $n");
    echo "ok $n\n";
}
check(valid_date('2028-02-29'),true);
check(valid_date('2026-02-29'),false);
check(valid_date([]),false);
foreach ([''=>'','2026-12-12'=>'Overdue','2026-12-13'=>'Due today','2026-12-20'=>'Due soon','2026-12-21'=>''] as $date=>$expected)
    check(timing($date,'2026-12-13','2026-12-20'),$expected);
check(findings('id1',['id2'],false,0),[]);
check(count(findings('',[],false,0)),1);
check(count(findings('id1',['id1','id1'],true,1)),4);
$save=$GLOBALS['hooks']['save_post_post'];
$stored='old';
$allowed=false;
$_POST=['mhp_token'=>'ok','mhp_date'=>'2026-12-16'];
$save(7); check($stored,'old');
$allowed=true;
$save(8); check($stored,'old');
$save(7); check($stored,'2026-12-16');
$_POST['mhp_date']='2026-15-42';
$save(7); check($stored,'2026-12-16');
$_POST['mhp_date']='';
$save(7); check($stored,null);

function current_datetime() { return new \DateTimeImmutable('2026-12-13 11:00:00'); }
function absint($n) { return abs((int)$n); }
function admin_url($path) { return $path; }
function esc_html($s) { return htmlspecialchars($s); }
function esc_url($s) { return $s; }
function wp_kses_post($s) { return $s; }
function paginate_links($args) { return $args['base']; }
function get_post_thumbnail_id($post) { return 0; }
class FakeQuery {
    public $posts=[];
    public $max_num_pages=2;
    function __construct($args) { $GLOBALS['args']=$args; }
}
class_alias(FakeQuery::class, 'WP_Query');
$_GET=['stale'=>'1','paged'=>'2'];
ob_start(); desk(); $html=ob_get_clean();
check($args['date_query'][0]['before'],'2026-06-16 11:00:00');
check($args['meta_query'][0]['compare'],'NOT EXISTS');
check($args['orderby']['modified'],'ASC');
check($args['paged'],2);
check(strpos($html,'&stale=1&paged=')!==false,true);
$_GET=['due'=>'1','stale'=>'1'];
ob_start(); desk(); ob_end_clean();
check($args['meta_value'],'2026-12-20');
check(isset($args['date_query']),false);
}
