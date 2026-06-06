<?php
namespace MyElementDesign\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

class Image_Widget extends Widget_Base {
    public function get_type(): string { return 'image'; }
    public function get_title(): string { return __( 'Image', 'my-element-design' ); }
    public function get_icon(): string { return 'dashicons-format-image'; }

    public function get_controls(): array {
        return [
            [ 'name' => 'url',           'label' => 'Image URL',     'type' => 'image',  'default' => '' ],
            [ 'name' => 'alt',           'label' => 'Alt Text',      'type' => 'text',   'default' => '' ],
            [ 'name' => 'width',         'label' => 'Width',         'type' => 'text',   'default' => '100%' ],
            [ 'name' => 'align',         'label' => 'Alignment',     'type' => 'select', 'default' => 'center', 'options' => ['left','center','right'] ],
            [ 'name' => 'link',          'label' => 'Link URL',      'type' => 'text',   'default' => '' ],
            [ 'name' => 'border_radius', 'label' => 'Border Radius', 'type' => 'text',   'default' => '' ],
        ];
    }

    public function render( array $settings ): void {
        $url    = esc_url( $this->get_setting( $settings, 'url' ) );
        $alt    = esc_attr( $this->get_setting( $settings, 'alt' ) );
        $width  = esc_attr( $this->get_setting( $settings, 'width', '100%' ) );
        $align  = esc_attr( $this->get_setting( $settings, 'align', 'center' ) );
        $link   = esc_url( $this->get_setting( $settings, 'link' ) );
        $radius = esc_attr( $this->get_setting( $settings, 'border_radius' ) );
        if ( ! $url ) { echo '<div class="med-image-placeholder" style="background:#f0f0f0;padding:20px;text-align:center;color:#aaa;">No image selected</div>'; return; }
        $style = "width:{$width};display:block;";
        if ( $radius ) $style .= "border-radius:{$radius};";
        $img = "<img src=\"{$url}\" alt=\"{$alt}\" style=\"{$style}\" class=\"med-image\">";
        echo "<div class=\"med-image-wrap\" style=\"text-align:{$align};\">";
        if ( $link ) echo "<a href=\"{$link}\">{$img}</a>";
        else         echo $img;
        echo '</div>';
    }
}
