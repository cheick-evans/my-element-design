<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

abstract class Widget_Base {
    abstract public function get_type(): string;
    abstract public function get_title(): string;
    abstract public function get_controls(): array;
    abstract public function render( array $settings ): void;

    public function get_icon(): string { return 'dashicons-admin-generic'; }
    public function get_category(): string { return 'basic'; }

    protected function get_setting( array $settings, string $key, $default = '' ) {
        return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
    }
}
