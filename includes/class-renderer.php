<?php
namespace MyElementDesign;

if ( ! defined( 'ABSPATH' ) ) exit;

class Renderer {

    public static function render_content( $content ) {
        if ( ! is_singular() ) return $content;
        $post_id = get_the_ID();
        if ( ! get_post_meta( $post_id, '_med_enabled', true ) ) return $content;

        $layout_json = get_post_meta( $post_id, '_med_layout', true );
        if ( ! $layout_json ) return $content;

        $layout = json_decode( $layout_json, true );
        if ( ! is_array( $layout ) ) return $content;

        $html = '<div class="med-page-builder">';
        foreach ( $layout as $section ) {
            $html .= self::render_section( $section );
        }
        $html .= '</div>';
        return $html;
    }

    public static function render_section( $section ) {
        $columns  = isset( $section['columns'] ) ? $section['columns'] : [];
        $col_count = count( $columns );
        $settings  = isset( $section['settings'] ) ? $section['settings'] : [];
        $bg_color  = isset( $settings['background_color'] ) ? esc_attr( $settings['background_color'] ) : '';
        $padding   = isset( $settings['padding'] ) ? esc_attr( $settings['padding'] ) : '40px 20px';

        $style = '';
        if ( $bg_color ) $style .= "background-color:{$bg_color};";
        if ( $padding )  $style .= "padding:{$padding};";

        $html  = '<section class="med-section" style="' . $style . '">';
        $html .= '<div class="med-section-inner med-columns-' . $col_count . '">';
        foreach ( $columns as $column ) {
            $html .= self::render_column( $column );
        }
        $html .= '</div></section>';
        return $html;
    }

    public static function render_column( $column ) {
        $widgets = isset( $column['widgets'] ) ? $column['widgets'] : [];
        $html    = '<div class="med-column">';
        foreach ( $widgets as $widget ) {
            $html .= self::render_widget( $widget );
        }
        $html .= '</div>';
        return $html;
    }

    public static function render_widget( $widget ) {
        $type     = isset( $widget['type'] ) ? $widget['type'] : '';
        $settings = isset( $widget['settings'] ) ? $widget['settings'] : [];
        $instance = \MyElementDesign\Plugin::instance()->widgets_manager->get_widget( $type );
        if ( ! $instance ) return '';
        ob_start();
        $instance->render( $settings );
        return ob_get_clean();
    }
}
