<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ELC_DB {
    public static function table() { return ELC_Activator::table_name(); }

    public static function insert_submission( $form_json, $label, $score ) {
        global $wpdb;
        $data = [
            'submission_date'   => current_time( 'mysql' ),
            'user_ip'           => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' ),
            'user_agent'        => sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ?? '' ),
            'form_data'         => wp_kses_post( $form_json ),
            'calculated_label'  => sanitize_text_field( $label ),
            'calculated_score'  => intval( $score ),
        ];
        $formats = [ '%s','%s','%s','%s','%s','%d' ];
        return $wpdb->insert( self::table(), $data, $formats );
    }

    public static function get_stats_counts() {
        global $wpdb; $tbl = self::table();
        $last_week  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tbl} WHERE submission_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)" );
        $last_month = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tbl} WHERE submission_date >= DATE_SUB(NOW(), INTERVAL 30 DAY)" );
        $last_year  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tbl} WHERE submission_date >= DATE_SUB(NOW(), INTERVAL 365 DAY)" );
        return compact( 'last_week','last_month','last_year' );
    }

    public static function get_daily_counts( $days = 7 ) {
        global $wpdb; $tbl = self::table(); $days = max(1, intval($days));
        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT DATE(submission_date) as date, COUNT(*) as count
             FROM {$tbl}
             WHERE submission_date >= DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY DATE(submission_date)
             ORDER BY date ASC", $days ), ARRAY_A );
        return $rows ?: [];
    }

    public static function get_submissions( $paged = 1, $per_page = 25 ) {
        global $wpdb; $tbl = self::table();
        $offset = max(0, (intval($paged)-1) * intval($per_page));
        $per    = max(1, intval($per_page));
        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT * FROM {$tbl} ORDER BY submission_date DESC LIMIT %d OFFSET %d",
            $per, $offset
        ), ARRAY_A );
        $total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$tbl}" );
        return [ 'rows' => $rows ?: [], 'total' => $total ];
    }

    public static function export_csv() {
        $data = self::get_submissions(1, 100000)['rows'];
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="elc_submissions.csv"');
        $out = fopen('php://output','w');
        fputcsv($out, ['id','submission_date','user_ip','user_agent','calculated_label','calculated_score','form_data']);
        foreach ($data as $r) {
            fputcsv($out, [ $r['id'],$r['submission_date'],$r['user_ip'],$r['user_agent'],$r['calculated_label'],$r['calculated_score'],$r['form_data'] ]);
        }
        fclose($out); exit;
    }
}

<?php
if (!defined('ABSPATH')) { exit; }

class ELC_DB {
  private static function table() { return ELC_Activator::table_name(); }

  public static function insert_submission($form_json, $label, $score) {
    global $wpdb;
    $data = [
      'submission_date'   => current_time('mysql'),
      'user_ip'           => isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : '',
      'user_agent'        => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '',
      'form_data'         => wp_kses_post($form_json),
      'calculated_label'  => sanitize_text_field($label),
      'calculated_score'  => intval($score),
    ];
    $formats = ['%s','%s','%s','%s','%s','%d'];
    return $wpdb->insert(self::table(), $data, $formats);
  }

  public static function get_counts_period($days) {
    global $wpdb;
    $table = self::table();
    $sql = $wpdb->prepare("SELECT COUNT(*) FROM $table WHERE submission_date >= DATE_SUB(NOW(), INTERVAL %d DAY)", $days);
    return intval($wpdb->get_var($sql));
  }

  public static function get_daily_counts($days = 7) {
    global $wpdb;
    $table = self::table();
    $sql = $wpdb->prepare("SELECT DATE(submission_date) as d, COUNT(*) as c FROM $table WHERE submission_date >= DATE_SUB(NOW(), INTERVAL %d DAY) GROUP BY DATE(submission_date) ORDER BY d ASC", $days);
    return $wpdb->get_results($sql, ARRAY_A);
  }

  public static function get_submissions($paged = 1, $per_page = 20) {
    global $wpdb;
    $offset = max(0, ($paged-1) * $per_page);
    $table = self::table();
    $items = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table ORDER BY id DESC LIMIT %d OFFSET %d", $per_page, $offset), ARRAY_A);
    $total = intval($wpdb->get_var("SELECT COUNT(*) FROM $table"));
    return [ 'items' => $items, 'total' => $total ];
  }

  public static function export_csv() {
    $submissions = self::get_submissions(1, PHP_INT_MAX)['items'];
    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=elc_submissions.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id','submission_date','user_ip','user_agent','calculated_label','calculated_score','form_data']);
    foreach ($submissions as $row) {
      fputcsv($out, [
        $row['id'], $row['submission_date'], $row['user_ip'], $row['user_agent'],
        $row['calculated_label'], $row['calculated_score'], $row['form_data']
      ]);
    }
    fclose($out);
    exit;
  }
}


