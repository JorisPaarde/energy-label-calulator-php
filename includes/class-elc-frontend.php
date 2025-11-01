<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

class ELC_Frontend {
    const ACTION = 'elc_submit';

    public function init() {
        add_shortcode( 'energy_label_calculator_simple', [ $this, 'shortcode' ] );
        add_action( 'admin_post_' . self::ACTION, [ $this, 'handle_submit' ] );
        add_action( 'admin_post_nopriv_' . self::ACTION, [ $this, 'handle_submit' ] );
    }

    public function shortcode( $atts = [] ) {
        ob_start();
        $vars = [ 'action' => self::ACTION ];
        include ELC_PHP_DIR . 'templates/form.php';
        return ob_get_clean();
    }

    public function handle_submit() {
        if ( ! isset($_POST['_wpnonce']) || ! wp_verify_nonce( $_POST['_wpnonce'], 'elc_form' ) ) {
            wp_die( 'Security check failed', 403 );
        }

        // Collect form data
        $fields = [ 'building_year','house_type','apartment_type','size_m2','ins_roof','ins_wall','ins_floor','ins_other','heating','ventilation','solar_panels','hot_water' ];
        $form = [];
        foreach ( $fields as $f ) { $form[$f] = isset($_POST[$f]) ? sanitize_text_field( wp_unslash($_POST[$f]) ) : ''; }

        // Score
        $result = ELC_Scoring::compute( $form );

        // Save
        $ok = ELC_DB::insert_submission( wp_json_encode($form), $result['label'], $result['score'] );

        // Redirect with message
        $redirect = add_query_arg( [ 'elc_thanks' => '1', 'label' => $result['label'], 'score' => $result['score'] ], wp_get_referer() ?: home_url('/') );
        wp_safe_redirect( $redirect );
        exit;
    }
}


