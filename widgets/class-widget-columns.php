<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Columns_Widget extends Widget_Base {
    public function get_type(): string { return 'columns'; }
    public function get_title(): string { return __( 'Columns', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-columns'; }
    public function get_category(): string { return 'layout'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'columns', 'label' => 'Number of Columns', 'type' => 'select', 'default' => '2', 'options' => ['2','3','4'] ],
            [ 'name' => 'gap',     'label' => 'Gap',               'type' => 'text',   'default' => '20px' ],
        ];
    }

    public function render( array $settings ): void {
        $cols = intval( $this->get_setting( $settings, 'columns', 2 ) );
        $gap  = esc_attr( $this->get_setting( $settings, 'gap', '20px' ) );
        echo "<div class=\"med-columns med-columns-{$cols}\" style=\"gap:{$gap};display:grid;grid-template-columns:repeat({$cols},1fr);\">"; 
        for ( $i = 1; $i <= $cols; $i++ ) {
            echo "<div class=\"med-col\">Column {$i}</div>";
        }
        echo '</div>';
    }
}
