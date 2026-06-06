<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Text_Widget extends Widget_Base {
    public function get_type(): string { return 'text'; }
    public function get_title(): string { return __( 'Text', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-editor-paragraph'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'content', 'label' => 'Content',   'type' => 'textarea', 'default' => 'Enter your text here...' ],
            [ 'name' => 'color',   'label' => 'Color',     'type' => 'color',    'default' => '#555555' ],
            [ 'name' => 'size',    'label' => 'Font Size', 'type' => 'text',     'default' => '' ],
            [ 'name' => 'align',   'label' => 'Alignment', 'type' => 'select',   'default' => 'left', 'options' => ['left','center','right','justify'] ],
        ];
    }

    public function render( array $settings ): void {
        $content = wp_kses_post( $this->get_setting( $settings, 'content', '' ) );
        $color   = esc_attr( $this->get_setting( $settings, 'color' ) );
        $size    = esc_attr( $this->get_setting( $settings, 'size' ) );
        $align   = esc_attr( $this->get_setting( $settings, 'align', 'left' ) );
        $style   = "text-align:{$align};";
        if ( $color ) $style .= "color:{$color};";
        if ( $size )  $style .= "font-size:{$size};";
        echo "<div class=\"med-text\" style=\"{$style}\">" . nl2br( $content ) . '</div>';
    }
}
