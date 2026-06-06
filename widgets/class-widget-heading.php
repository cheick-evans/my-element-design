<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Heading extends Widget_Base {
    public function get_type(): string { return 'heading'; }
    public function get_title(): string { return __( 'Heading', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-editor-textcolor'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'title',  'label' => 'Title',     'type' => 'text',   'default' => 'Your Heading' ],
            [ 'name' => 'tag',    'label' => 'HTML Tag',  'type' => 'select', 'default' => 'h2', 'options' => ['h1','h2','h3','h4','h5','h6'] ],
            [ 'name' => 'align',  'label' => 'Alignment', 'type' => 'select', 'default' => 'left', 'options' => ['left','center','right'] ],
            [ 'name' => 'color',  'label' => 'Color',     'type' => 'color',  'default' => '#333333' ],
            [ 'name' => 'size',   'label' => 'Font Size', 'type' => 'text',   'default' => '' ],
        ];
    }

    public function render( array $settings ): void {
        $title = wp_kses_post( $this->get_setting( $settings, 'title', 'Your Heading' ) );
        $tag   = in_array( $this->get_setting( $settings, 'tag' ), ['h1','h2','h3','h4','h5','h6'] ) ? $this->get_setting( $settings, 'tag' ) : 'h2';
        $align = esc_attr( $this->get_setting( $settings, 'align', 'left' ) );
        $color = esc_attr( $this->get_setting( $settings, 'color' ) );
        $size  = esc_attr( $this->get_setting( $settings, 'size' ) );
        $style = '';
        if ( $color ) $style .= "color:{$color};";
        if ( $size )  $style .= "font-size:{$size};";
        echo "<{$tag} class=\"med-heading\" style=\"text-align:{$align};{$style}\">{$title}</{$tag}>";
    }
}
