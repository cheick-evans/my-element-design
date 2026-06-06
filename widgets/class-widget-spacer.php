<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Spacer_Widget extends Widget_Base {
    public function get_type(): string { return 'spacer'; }
    public function get_title(): string { return __( 'Spacer', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-minus'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'height', 'label' => 'Height', 'type' => 'text', 'default' => '50px' ],
        ];
    }

    public function render( array $settings ): void {
        $height = esc_attr( $this->get_setting( $settings, 'height', '50px' ) );
        echo "<div class=\"med-spacer\" style=\"height:{$height};\"></div>";
    }
}
