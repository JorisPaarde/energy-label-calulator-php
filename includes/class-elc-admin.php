<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ELC_Admin {
    public function init() {
        add_action( 'admin_menu', [ $this, 'menu' ] );
    }

    public function menu() {
        add_menu_page( 'Energielabel', 'Energielabel', 'manage_options', 'elc-dashboard', [ $this, 'dashboard' ], 'dashicons-chart-area', 30 );
        add_submenu_page( 'elc-dashboard', 'Submissions', 'Submissions', 'manage_options', 'elc-submissions', [ $this, 'submissions' ] );
    }

    public function dashboard() {
        if ( ! current_user_can('manage_options') ) { return; }
        $stats7  = ELC_DB::get_daily_counts(7);
        $stats30 = ELC_DB::get_daily_counts(30);
        $counts  = ELC_DB::get_stats_counts();
        include ELC_PHP_DIR . 'templates/admin-dashboard.php';
    }

    public function submissions() {
        if ( ! current_user_can('manage_options') ) { return; }
        if ( isset($_GET['export']) && $_GET['export'] === 'csv' ) {
            ELC_DB::export_csv();
        }
        $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $per   = 25;
        $data  = ELC_DB::get_submissions($paged, $per);
        include ELC_PHP_DIR . 'templates/admin-list.php';
    }
}


