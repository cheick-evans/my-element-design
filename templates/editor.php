<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php esc_html_e( 'My Element Design - Editor', 'my-element-design' ); ?></title>
<?php wp_head(); ?>
</head>
<body class="med-editor-body">

<div id="med-editor-wrap">

  <div id="med-topbar">
    <div class="med-topbar-left">
      <span class="med-logo">&#9889; My Element Design</span>
      <?php if ( ! empty( $posts ) ) : ?>
      <select id="med-page-switcher">
        <option value="0"><?php esc_html_e( '&#8212; Select a page &#8212;', 'my-element-design' ); ?></option>
        <?php foreach ( $posts as $p ) : ?>
        <option value="<?php echo esc_attr( $p->ID ); ?>" <?php selected( $post_id, $p->ID ); ?>>
          <?php echo esc_html( $p->post_title ); ?> (<?php echo esc_html( $p->post_status ); ?>)
        </option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>
    </div>
    <div class="med-topbar-center">
      <button id="med-btn-undo" title="Undo (Ctrl+Z)">&#8617;</button>
      <button id="med-btn-redo" title="Redo (Ctrl+Y)">&#8618;</button>
    </div>
    <div class="med-topbar-right">
      <button id="med-btn-save" class="med-btn-primary">&#128190; Save</button>
      <?php if ( $post_id ) : ?>
      <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" target="_blank" class="med-btn-secondary">&#127760; View Page</a>
      <?php endif; ?>
      <a href="<?php echo esc_url( admin_url() ); ?>" class="med-btn-secondary">&#x2715; Exit</a>
    </div>
  </div>

  <div id="med-main">

    <div id="med-panel-left">
      <div class="med-panel-header">
        <span><?php esc_html_e( 'Widgets', 'my-element-design' ); ?></span>
        <input type="search" id="med-widget-search" placeholder="<?php esc_attr_e( 'Search widgets...', 'my-element-design' ); ?>">
      </div>
      <div id="med-widget-list"></div>
    </div>

    <div id="med-canvas-wrap">
      <div id="med-canvas-toolbar">
        <button class="med-device-btn active" data-device="desktop" title="Desktop">&#128421;</button>
        <button class="med-device-btn" data-device="tablet" title="Tablet">&#128250;</button>
        <button class="med-device-btn" data-device="mobile" title="Mobile">&#128242;</button>
        <button id="med-add-section">&#xFF0B; <?php esc_html_e( 'Add Section', 'my-element-design' ); ?></button>
      </div>
      <div id="med-canvas" class="device-desktop"></div>
    </div>

    <div id="med-panel-right">
      <div class="med-panel-header">
        <button id="med-panel-tab-widget" class="med-tab active"><?php esc_html_e( 'Widget', 'my-element-design' ); ?></button>
        <button id="med-panel-tab-section" class="med-tab"><?php esc_html_e( 'Section', 'my-element-design' ); ?></button>
        <button id="med-panel-tab-page" class="med-tab"><?php esc_html_e( 'Page', 'my-element-design' ); ?></button>
      </div>
      <div id="med-controls-wrap">
        <div id="med-no-selection"><?php esc_html_e( 'Select an element to edit its settings.', 'my-element-design' ); ?></div>
        <div id="med-controls-form" style="display:none;"></div>
      </div>
    </div>

  </div>

</div>

<div id="med-toast" class="med-toast" style="display:none;"></div>

<?php wp_footer(); ?>
</body>
</html>
