<?php
namespace MyElementDesign;

if ( ! defined( 'ABSPATH' ) ) exit;

class Plugin {
    private static $instance = null;
    public $widgets_manager;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }

    private function load_dependencies() {
        require_once MED_PATH . 'includes/class-editor.php';
        require_once MED_PATH . 'includes/class-renderer.php';
        require_once MED_PATH . 'includes/class-widgets-manager.php';
        require_once MED_PATH . 'widgets/class-widget-base.php';
        require_once MED_PATH . 'widgets/class-widget-heading.php';
        require_once MED_PATH . 'widgets/class-widget-text.php';
        require_once MED_PATH . 'widgets/class-widget-image.php';
        require_once MED_PATH . 'widgets/class-widget-button.php';
        require_once MED_PATH . 'widgets/class-widget-spacer.php';
        require_once MED_PATH . 'widgets/class-widget-columns.php';
        require_once MED_PATH . 'widgets/class-widget-hero.php';
        $this->widgets_manager = new Widgets_Manager();
    }

    private function init_hooks() {
        add_action( 'admin_menu', [ $this, 'register_admin_menu' ] );
        add_action( 'admin_bar_menu', [ $this, 'add_edit_button' ], 100 );
        add_action( 'wp_ajax_med_save_layout', [ 'MyElementDesign\\Editor', 'ajax_save_layout' ] );
        add_action( 'wp_ajax_med_load_layout', [ 'MyElementDesign\\Editor', 'ajax_load_layout' ] );
        add_filter( 'the_content', [ 'MyElementDesign\\Renderer', 'render_content' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_editor_assets' ] );
    }

    public function register_admin_menu() {
        add_menu_page(
            __( 'My Element Design', 'my-element-design' ),
            __( 'Element Design', 'my-element-design' ),
            'edit_posts',
            'my-element-design',
            [ 'MyElementDesign\\Editor', 'render_editor_page' ],
            'dashicons-layout',
            30
        );
        add_submenu_page(
            'my-element-design',
            __( 'Edit with Builder', 'my-element-design' ),
            __( 'New Design', 'my-element-design' ),
            'edit_posts',
            'my-element-design-new',
            [ 'MyElementDesign\\Editor', 'render_new_page' ]
        );
    }

    public function add_edit_button( $wp_admin_bar ) {
        if ( ! is_singular() || ! current_user_can( 'edit_posts' ) ) return;
        $wp_admin_bar->add_node([
            'id'    => 'med-edit',
            'title' => 'Edit with Builder',
            'href'  => admin_url( 'admin.php?page=my-element-design&post_id=' . get_the_ID() ),
        ]);
    }

    public function enqueue_frontend_assets() {
        wp_enqueue_style( 'med-frontend', MED_URL . 'assets/css/frontend.css', [], MED_VERSION );
        wp_enqueue_script( 'med-frontend', MED_URL . 'assets/js/frontend.js', [], MED_VERSION, true );
    }

    public function enqueue_editor_assets( $hook ) {
        if ( strpos( $hook, 'my-element-design' ) === false ) return;
        wp_enqueue_media();
        wp_enqueue_style( 'med-editor', MED_URL . 'assets/css/editor.css', [], MED_VERSION );
        wp_enqueue_script( 'med-editor', MED_URL . 'assets/js/editor.js', [ 'jquery', 'jquery-ui-draggable', 'jquery-ui-sortable' ], MED_VERSION, true );
        $widgets = Plugin::instance()->widgets_manager->get_widgets_for_js();
        wp_localize_script( 'med-editor', 'MED_Config', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'med_nonce' ),
            'widgets'  => $widgets,
            'post_id'  => isset( $_GET['post_id'] ) ? intval( $_GET['post_id'] ) : 0,
        ]);
    }
}
