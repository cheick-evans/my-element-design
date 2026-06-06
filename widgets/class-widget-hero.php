<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Hero_Widget extends Widget_Base {
    public function get_type(): string { return 'hero'; }
    public function get_title(): string { return __( 'Hero Banner', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-cover-image'; }
    public function get_category(): string { return 'featured'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'title',      'label' => 'Title',            'type' => 'text',     'default' => 'Welcome to My Site' ],
            [ 'name' => 'subtitle',   'label' => 'Subtitle',         'type' => 'textarea', 'default' => 'A great place to start.' ],
            [ 'name' => 'btn_text',   'label' => 'Button Text',      'type' => 'text',     'default' => 'Get Started' ],
            [ 'name' => 'btn_url',    'label' => 'Button URL',       'type' => 'text',     'default' => '#' ],
            [ 'name' => 'bg_image',   'label' => 'Background Image', 'type' => 'image',    'default' => '' ],
            [ 'name' => 'bg_color',   'label' => 'Background Color', 'type' => 'color',    'default' => '#1e3a5f' ],
            [ 'name' => 'text_color', 'label' => 'Text Color',       'type' => 'color',    'default' => '#ffffff' ],
            [ 'name' => 'min_height', 'label' => 'Min Height',       'type' => 'text',     'default' => '500px' ],
            [ 'name' => 'overlay',    'label' => 'Overlay Opacity',  'type' => 'text',     'default' => '0.4' ],
        ];
    }

    public function render( array $settings ): void {
        $title      = wp_kses_post( $this->get_setting( $settings, 'title', 'Welcome' ) );
        $subtitle   = wp_kses_post( $this->get_setting( $settings, 'subtitle', '' ) );
        $btn_text   = esc_html( $this->get_setting( $settings, 'btn_text' ) );
        $btn_url    = esc_url( $this->get_setting( $settings, 'btn_url', '#' ) );
        $bg_image   = esc_url( $this->get_setting( $settings, 'bg_image' ) );
        $bg_color   = esc_attr( $this->get_setting( $settings, 'bg_color', '#1e3a5f' ) );
        $text_color = esc_attr( $this->get_setting( $settings, 'text_color', '#ffffff' ) );
        $min_height = esc_attr( $this->get_setting( $settings, 'min_height', '500px' ) );
        $overlay    = floatval( $this->get_setting( $settings, 'overlay', '0.4' ) );

        $style = "min-height:{$min_height};display:flex;align-items:center;justify-content:center;text-align:center;position:relative;overflow:hidden;";
        if ( $bg_image ) {
            $style .= "background-image:url('{$bg_image}');background-size:cover;background-position:center;";
        } else {
            $style .= "background-color:{$bg_color};";
        }

        echo "<div class=\"med-hero\" style=\"{$style}\">";
        if ( $bg_image && $overlay > 0 ) {
            echo "<div class=\"med-hero-overlay\" style=\"position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,{$overlay});\"></div>";
        }
        echo "<div class=\"med-hero-content\" style=\"position:relative;z-index:1;color:{$text_color};padding:40px 20px;\">";
        echo "<h1 class=\"med-hero-title\">{$title}</h1>";
        if ( $subtitle ) echo "<p class=\"med-hero-subtitle\">{$subtitle}</p>";
        if ( $btn_text ) {
            echo "<a href=\"{$btn_url}\" class=\"med-hero-btn\" style=\"display:inline-block;margin-top:20px;padding:14px 32px;background:#ffffff;color:#333;border-radius:4px;text-decoration:none;font-weight:bold;\">{$btn_text}</a>";
        }
        echo '</div></div>';
    }
}
