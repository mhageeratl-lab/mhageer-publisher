<?php
/**
 * Plugin Name: Mhageer Publisher
 * Description: A review desk for time-sensitive posts and repeated images.
 * Version: 0.2.2
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Mhageer
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: mhageer-publisher
 */
namespace Mhageer\Publisher;
defined('ABSPATH') || exit;

// Preserve existing private review dates from versions through 0.2.1.
const REVIEW_META_KEY = '_mhp_review';

function valid_date($value) {
    return is_string($value) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $m)
        && checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
}

function timing($date, $today, $week) {
    if (!valid_date($date)) return '';
    if ($date < $today) return 'Overdue';
    if ($date === $today) return 'Due today';
    return $date <= $week ? 'Due soon' : '';
}

function findings($cover, $images, $shared, $empty) {
    $issues = [];
    if (!$cover) $issues[] = 'Choose a featured image';
    if ($shared && $cover) $issues[] = 'Cover shared with another post on this page';
    if ($cover && in_array($cover, $images, true)) $issues[] = 'Cover also appears in the article';
    if (count($images) > count(array_unique($images))) $issues[] = 'Repeated image in the article';
    if ($empty) $issues[] = 'Check alt text on ' . $empty . ' image(s) unless decorative';
    return $issues;
}

add_action('add_meta_boxes_post', function () {
    add_meta_box('mhageer-publisher-review', 'Mhageer • Editorial review', function ($post) {
        wp_nonce_field('mhageer_publisher_date_' . $post->ID, 'mhageer_publisher_token');
        echo '<label for="mhageer-publisher-date">Review on (site time)</label><br><input id="mhageer-publisher-date" type="date" name="mhageer_publisher_date" value="' .
            esc_attr(get_post_meta($post->ID, REVIEW_META_KEY, true)) . '">';
        echo '<p>Set this to the first day an offer or guide needs checking. Clear it to remove the reminder. The post stays online.</p>';
    }, 'post', 'side');
});

add_action('save_post_post', function ($id) {
    if (!isset($_POST['mhageer_publisher_token'], $_POST['mhageer_publisher_date']) || !is_string($_POST['mhageer_publisher_token'])
        || !is_string($_POST['mhageer_publisher_date']) || !current_user_can('edit_post', $id) || wp_is_post_autosave($id) || wp_is_post_revision($id)
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['mhageer_publisher_token'])), 'mhageer_publisher_date_' . $id)) return;
    $date = sanitize_text_field(wp_unslash($_POST['mhageer_publisher_date']));
    if ($date === '' && !empty($_POST['mhageer_publisher_date'])) return;
    if ($date === '') delete_post_meta($id, REVIEW_META_KEY);
    elseif (valid_date($date)) update_post_meta($id, REVIEW_META_KEY, $date);
});

add_action('admin_menu', function () {
    $hook = add_posts_page('Mhageer Publisher', 'Mhageer Publisher', 'edit_others_posts', 'mhageer-publisher-desk', __NAMESPACE__ . '\\desk');
    add_action('load-' . $hook, function () {
        wp_register_style('mhageer-publisher-desk', false, [], '0.2.2');
        wp_enqueue_style('mhageer-publisher-desk');
        wp_add_inline_style('mhageer-publisher-desk', '.mhageer-publisher-desk{max-width:1040px;color:#163335}
.mhageer-publisher-desk section{background:linear-gradient(115deg,#102f35,#145951);color:white;border-radius:16px;padding:26px;margin:14px 0 20px}
.mhageer-publisher-desk small{color:#a3edd1;letter-spacing:2px;font-weight:700}
.mhageer-publisher-desk h2{color:white;font-size:clamp(23px,3vw,34px);line-height:1.2;margin:15px 0}
.mhageer-publisher-desk section div{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.mhageer-publisher-desk b{font-size:24px;color:#ffda93;line-height:1.5}
.mhageer-publisher-desk b:not(:first-child){margin-left:15px}
.mhageer-publisher-desk article{display:grid;grid-template-columns:70px 1fr auto;gap:18px;align-items:center;padding:18px;background:white;margin:9px 0;border:1px solid #d7e2df;border-radius:12px}
.mhageer-publisher-desk article img,.mhageer-publisher-desk article span{width:70px;height:70px;border-radius:9px;object-fit:cover;background:#e5f4ef;color:#175848;text-align:center;font:bold 28px/70px Georgia}
.mhageer-publisher-desk h3{margin:0 0 5px;font-size:16px;overflow-wrap:anywhere}
.mhageer-publisher-desk article p{margin:2px 0;color:#465761}
.mhageer-publisher-desk strong{color:#93421b}
.mhageer-publisher-desk .page-numbers{display:inline-block;padding:10px}
@media(max-width:600px){.mhageer-publisher-desk article{grid-template-columns:1fr}.mhageer-publisher-desk article img,.mhageer-publisher-desk article span{display:none}.mhageer-publisher-desk section div{display:grid;grid-template-columns:auto 1fr}.mhageer-publisher-desk b:not(:first-child){margin:0}}');
    });
});

function desk() {
    if (!current_user_can('edit_others_posts')) return;
    $now = current_datetime();
    $today = $now->format('Y-m-d');
    $week = $now->modify('+7 days')->format('Y-m-d');
    // Read-only navigation, never used to change content.
    $due = filter_input(INPUT_GET, 'due', FILTER_VALIDATE_INT) === 1;
    $stale = !$due && filter_input(INPUT_GET, 'stale', FILTER_VALIDATE_INT) === 1;
    $page = max(1, (int) filter_input(INPUT_GET, 'paged', FILTER_VALIDATE_INT));
    $args = ['post_type'=>'post', 'post_status'=>'publish', 'posts_per_page'=>40,
        'paged'=>$page, 'orderby'=>['date'=>'DESC','ID'=>'DESC']];
    if ($due) {
        $args['meta_key'] = REVIEW_META_KEY;
        $args['meta_value'] = $week;
        $args['meta_compare'] = '<=';
        $args['orderby'] = ['meta_value'=>'ASC','ID'=>'ASC'];
    }
    if ($stale) {
        $args['date_query'] = [['column'=>'post_modified', 'before'=>$now->modify('-180 days')->format('Y-m-d H:i:s'), 'inclusive'=>true]];
        $args['meta_query'] = [['key'=>REVIEW_META_KEY, 'compare'=>'NOT EXISTS']];
        $args['orderby'] = ['modified'=>'ASC','ID'=>'ASC'];
    }
    $query = new \WP_Query($args);
    $posts = array_filter($query->posts, function ($p) { return current_user_can('edit_post', $p->ID); });
    $covers = array_count_values(array_map('get_post_thumbnail_id', $posts));
    $rows = [];
    $urgent = $visual = 0;
    foreach ($posts as $p) {
        $date = get_post_meta($p->ID, REVIEW_META_KEY, true);
        $when = timing($date, $today, $week);
        $id = get_post_thumbnail_id($p);
        $cover = $id && wp_attachment_is_image($id) ? 'id'.$id : '';
        $html = new \WP_HTML_Tag_Processor($p->post_content);
        $images = [];
        $empty = 0;
        while ($html->next_tag('IMG')) {
            $src = (string)$html->get_attribute('src');
            if (preg_match('/\bwp-image-(\d+)\b/', (string)$html->get_attribute('class'), $match)) {
                $images[] = 'id'.(int)$match[1];
            } elseif ($src !== '') {
                $images[] = $src;
            }
            if (trim((string)$html->get_attribute('alt')) === '') $empty++;
        }
        $issues = findings($cover, $images, ($covers[$id] ?? 0)>1, $empty);
        if ($issues) $visual++;
        if ($when) $urgent++;
        $rank = $when ? 0 : ($issues ? 1 : 2);
        $rows[] = [$rank, $date, $p, $when, $issues, $cover];
    }
    if (!$stale) usort($rows, function ($a,$b) { return ($a[0] <=> $b[0]) ?: strcmp($a[1],$b[1]); });
    $url = admin_url('edit.php?page=mhageer-publisher-desk');
    ?>
    <div class="wrap mhageer-publisher-desk">
    <h1>Mhageer Publisher</h1>
    <section><small>EDITORIAL DESK &nbsp; / &nbsp; <?php echo esc_html($today); ?></small>
    <h2>What needs attention?</h2>
    <div><b><?php echo count($rows); ?></b> posts on this page
    <b><?php echo (int) $urgent; ?></b> overdue or due within 7 days
    <b><?php echo (int) $visual; ?></b> with image checks</div></section>
    <p><a class="button <?php if (!$due && !$stale) echo 'button-primary'; ?>" href="<?php echo esc_url($url); ?>">All published posts</a>
    <a class="button <?php if ($due) echo 'button-primary'; ?>" href="<?php echo esc_url($url.'&due=1'); ?>">Review queue</a>
    <a class="button <?php if ($stale) echo 'button-primary'; ?>" href="<?php echo esc_url($url.'&stale=1'); ?>">Unscheduled • 180+ days old</a></p>
    <?php if ($stale) echo '<p>Last updated at least 180 days ago, oldest first. Check dates, prices and links before scheduling the next review.</p>'; ?>
    <p>Set a review date in the post editor. Image checks are suggestions. Nothing is unpublished automatically.</p>
    <?php if (!$rows) echo '<p>No matching posts on this page.</p>';
    foreach ($rows as list($rank,$date,$post,$when,$issues,$cover)) { ?>
        <article>
        <?php echo $cover ? get_the_post_thumbnail($post, 'thumbnail') : '<span aria-hidden="true">M</span>'; ?>
        <div><h3><?php echo esc_html(get_the_title($post) ?: 'Untitled'); ?></h3>
        <?php echo '<p>Updated '.esc_html(get_post_modified_time('Y-m-d', false, $post)).' · <a href="'.esc_url(get_permalink($post)).'">View article</a></p>';
        if ($date) echo '<strong>'.esc_html(($when ?: 'Review').' · '.$date).'</strong>';
        foreach ($issues as $issue) echo '<p>'.esc_html($issue).'</p>';
        if (!$issues) echo '<p>No image flags</p>'; ?>
        </div><a class="button" href="<?php echo esc_url(get_edit_post_link($post->ID,'raw')); ?>">Edit post</a>
        </article>
    <?php }
    echo wp_kses_post(paginate_links(['base'=>$url.($due?'&due=1':($stale?'&stale=1':'')).'&paged=%#%', 'format'=>'', 'current'=>$page,'total'=>$query->max_num_pages]) ?: '');
    echo '</div>';
}
