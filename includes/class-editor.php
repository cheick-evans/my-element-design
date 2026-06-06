<?php
namespace MyElementDesign;

if ( ! defined( 'ABSPATH' ) ) exit;

class Editor {

    public static function render_editor_page() {
        $post_id = isset( $_GET['post_id'] ) ? intval( $_GET['post_id'] ) : 0;
        $posts   = get_posts( [ 'post_type' => 'page', 'posts_per_page' => 50, 'post_status' => 'any' ] );
        include MED_PATH . 'templates/editor.php';
    }

    public static function render_new_page() {
        $post_id = wp_insert_post([
            'post_title'  => __( 'New Design', 'my-element-design' ),
            'post_status' => 'draft',
            'post_type'   => 'page',
        ]);
        wp_redirect( admin_url( 'admin.php?page=my-element-design&post_id=' . $post_id ) );
        exit;
    }

    public static function ajax_save_layout() {
        check_ajax_referer( 'med_nonce', 'nonce' );
        if ( ! current_user_can( 'edit_posts' ) ) wp_send_json_error( 'Unauthorized' );

        $post_id = intval( $_POST['post_id'] );
        $layout  = wp_unslash( $_POST['layout'] );

        $decoded = json_decode( $layout, true );
        if ( json_last_error() !== JSON_ERROR_NONE ) {
            wp_send_json_error( 'Invalid layout data' );
        }

        update_post_meta( $post_id, '_med_layout', wp_slash( $layout ) );
        update_post_meta( $post_id, '_med_enabled', '1' );

        $post = get_post( $post_id );
        if ( $post && $post->post_status === 'draft' ) {
            wp_update_post( [ 'ID' => $post_id, 'post_status' => 'publish' ] );
        }

        wp_send_json_success( [
            'message'   => __( 'Layout saved!', 'my-element-design' ),
            'permalink' => get_permalink( $post_id ),
        ]);
    }

    public static function ajax_load_layout() {
        check_ajax_referer( 'med_nonce', 'nonce' );
        if ( ! current_user_can( 'edit_posts' ) ) wp_send_json_error( 'Unauthorized' );

        $post_id = intval( $_POST['post_id'] );
        $layout  = get_post_meta( $post_id, '_med_layout', true );
        wp_send_json_success( [ 'layout' => $layout ? json_decode( $layout, true ) : [] ] );
    }
}
