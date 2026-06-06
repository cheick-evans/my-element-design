<?php
namespace MyElementDesign;

if ( ! defined( 'ABSPATH' ) ) exit;

class Widgets_Manager {
    private $widgets = [];

    public function __construct() {
        $this->register_default_widgets();
    }

    private function register_default_widgets() {
        $default = [
            new Widgets\Heading(),
            new Widgets\Text_Widget(),
            new Widgets\Image_Widget(),
            new Widgets\Button_Widget(),
            new Widgets\Spacer_Widget(),
            new Widgets\Columns_Widget(),
            new Widgets\Hero_Widget(),
        ];
        foreach ( $default as $widget ) {
            $this->widgets[ $widget->get_type() ] = $widget;
        }
        do_action( 'med_register_widgets', $this );
    }

    public function register( $widget ) {
        $this->widgets[ $widget->get_type() ] = $widget;
    }

    public function get_widget( $type ) {
        return isset( $this->widgets[ $type ] ) ? $this->widgets[ $type ] : null;
    }

    public function get_widgets_for_js() {
        $out = [];
        foreach ( $this->widgets as $widget ) {
            $out[] = [
                'type'     => $widget->get_type(),
                'title'    => $widget->get_title(),
                'icon'     => $widget->get_icon(),
                'category' => $widget->get_category(),
                'controls' => $widget->get_controls(),
            ];
        }
        return $out;
    }
}
