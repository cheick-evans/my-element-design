<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Button_Widget extends Widget_Base {
    public function get_type(): string { return 'button'; }
    public function get_title(): string { return __( 'Button', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-button'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'text',          'label' => 'Button Text', 'type' => 'text',   'default' => 'Click Here' ],
            [ 'name' => 'url',           'label' => 'URL',         'type' => 'text',   'default' => '#' ],
            [ 'name' => 'target',        'label' => 'Target',      'type' => 'select', 'default' => '_self', 'options' => ['_self','_blank'] ],
            [ 'name' => 'align',         'label' => 'Alignment',   'type' => 'select', 'default' => 'center', 'options' => ['left','center','right'] ],
            [ 'name' => 'bg_color',      'label' => 'Background',  'type' => 'color',  'default' => '#0073aa' ],
            [ 'name' => 'text_color',    'label' => 'Text Color',  'type' => 'color',  'default' => '#ffffff' ],
            [ 'name' => 'padding',       'label' => 'Padding',     'type' => 'text',   'default' => '12px 24px' ],
            [ 'name' => 'border_radius', 'label' => 'Border Radius','type' => 'text',  'default' => '4px' ],
            [ 'name' => 'font_size',     'label' => 'Font Size',   'type' => 'text',   'default' => '' ],
        ];
    }

    public function render( array $settings ): void {
        $text   = esc_html( $this->get_setting( $settings, 'text', 'Click Here' ) );
        $url    = esc_url( $this->get_setting( $settings, 'url', '#' ) );
        $target = esc_attr( $this->get_setting( $settings, 'target', '_self' ) );
        $align  = esc_attr( $this->get_setting( $settings, 'align', 'center' ) );
        $bg     = esc_attr( $this->get_setting( $settings, 'bg_color', '#0073aa' ) );
        $color  = esc_attr( $this->get_setting( $settings, 'text_color', '#ffffff' ) );
        $pad    = esc_attr( $this->get_setting( $settings, 'padding', '12px 24px' ) );
        $radius = esc_attr( $this->get_setting( $settings, 'border_radius', '4px' ) );
        $size   = esc_attr( $this->get_setting( $settings, 'font_size' ) );
        $style  = "background-color:{$bg};color:{$color};padding:{$pad};border-radius:{$radius};display:inline-block;text-decoration:none;border:none;cursor:pointer;";
        if ( $size ) $style .= "font-size:{$size};";
        echo "<div class=\"med-button-wrap\" style=\"text-align:{$align};\">";
        echo "<a href=\"{$url}\" target=\"{$target}\" class=\"med-button\" style=\"{$style}\">{$text}</a>";
        echo '</div>';
    }
}
