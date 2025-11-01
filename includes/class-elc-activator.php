<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ELC_Activator {
    public static function activate() {
        global $wpdb;
        $table = self::table_name();
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$table} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            user_ip varchar(45) NOT NULL,
            user_agent text,
            form_data longtext NOT NULL,
            calculated_label varchar(10) NOT NULL,
            calculated_score int(11) NOT NULL,
            PRIMARY KEY  (id),
            KEY submission_date (submission_date),
            KEY calculated_label (calculated_label)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
    }

    public static function table_name() {
        global $wpdb;
        return $wpdb->prefix . 'elc_submissions';
    }
}

<?php
if (!defined('ABSPATH')) { exit; }

class ELC_Activator {
  public static function activate() {
    global $wpdb;
    $table = self::table_name();
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (
      id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      submission_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      user_ip varchar(45) NOT NULL,
      user_agent text,
      form_data longtext NOT NULL,
      calculated_label varchar(10) NOT NULL,
      calculated_score int(11) NOT NULL,
      PRIMARY KEY  (id),
      KEY submission_date (submission_date),
      KEY calculated_label (calculated_label)
    ) $charset_collate;";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
  }

  public static function table_name() {
    global $wpdb;
    return $wpdb->prefix . 'elc_submissions';
  }
}


