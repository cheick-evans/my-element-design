/* global MED_Config, wp */
(function ($) {
  'use strict';

  var state = {
    layout: [],
    selected: null,
    history: [],
    historyIdx: -1,
    postId: MED_Config.post_id || 0,
    widgets: MED_Config.widgets || [],
    dirty: false,
  };

  $(document).ready(function () {
    buildWidgetPanel();
    loadLayout();
    bindTopbar();
    bindDeviceBtns();
    bindPanelTabs();
  });

  function buildWidgetPanel() {
    var categories = {};
    state.widgets.forEach(function (w) {
      var cat = w.category || 'basic';
      if (!categories[cat]) categories[cat] = [];
      categories[cat].push(w);
    });
    var iconMap = {
      'dashicons-editor-textcolor': '🔤',
      'dashicons-editor-paragraph': '📝',
      'dashicons-format-image': '🖼️',
      'dashicons-button': '🔘',
      'dashicons-minus': '↕️',
      'dashicons-columns': '⬛',
      'dashicons-cover-image': '🌄',
    };
    var $list = $('#med-widget-list').empty();
    Object.keys(categories).forEach(function (cat) {
      $list.append('<div class="med-widget-category">' + cap(cat) + '</div>');
      categories[cat].forEach(function (w) {
        var icon = iconMap[w.icon] || '📦';
        $list.append(
          '<div class="med-widget-item" data-type="' + w.type + '" draggable="true">' +
          '<span class="med-widget-icon">' + icon + '</span>' +
          '<span class="med-widget-label">' + w.title + '</span>' +
          '</div>'
        );
      });
    });
    $list.on('dragstart', '.med-widget-item', function (e) {
      e.originalEvent.dataTransfer.setData('text/plain', $(this).data('type'));
      e.originalEvent.dataTransfer.effectAllowed = 'copy';
    });
    $('#med-widget-search').on('input', function () {
      var q = $(this).val().toLowerCase();
      $('.med-widget-item').each(function () {
        $(this).toggle($(this).find('.med-widget-label').text().toLowerCase().indexOf(q) >= 0);
      });
      $('.med-widget-category').each(function () {
        $(this).toggle($(this).nextUntil('.med-widget-category').filter(':visible').length > 0);
      });
    });
  }

  function loadLayout() {
    if (!state.postId) { renderCanvas(); pushHistory(); return; }
    $.post(MED_Config.ajax_url, {
      action: 'med_load_layout', nonce: MED_Config.nonce, post_id: state.postId
    }, function (res) {
      if (res.success && res.data.layout && res.data.layout.length) {
        state.layout = res.data.layout;
      }
      renderCanvas();
      pushHistory();
    });
  }

  function renderCanvas() {
    var $canvas = $('#med-canvas').empty();
    if (!state.layout.length) {
      $canvas.append(buildEmptyState());
      return;
    }
    var $inner = $('<div id="med-canvas-inner"></div>');
    $canvas.append($inner);
    state.layout.forEach(function (section, si) {
      $inner.append(buildSectionEl(section, si));
    });
    initSortables();
  }

  function buildEmptyState() {
    return $(
      '<div id="med-empty-state">' +
      '<div class="med-empty-icon">🎗️</div>' +
      '<p>Canvas empty. Click "+ Add Section" to start building.</p>' +
      '<button id="med-start-btn" class="med-btn-primary">＋ Add Section</button>' +
      '</div>'
    ).on('click', '#med-start-btn', addSection);
  }

  function buildSectionEl(section, si) {
    var settings = section.settings || {};
    var bg  = settings.background_color || '';
    var pad = settings.padding || '40px 20px';
    var style = (bg ? 'background-color:' + bg + ';' : '') + 'padding:' + pad + ';';
    var $section = $(
      '<div class="med-section-el" data-si="' + si + '" style="' + style + '">' +
      '<div class="med-section-toolbar">' +
      '<button class="med-sec-up" title="Up">↑</button>' +
      '<button class="med-sec-down" title="Down">↓</button>' +
      '<button class="med-sec-dup" title="Duplicate">⧉</button>' +
      '<button class="med-sec-del" title="Delete">🗑</button>' +
      '</div>' +
      '<div class="med-columns-wrap"></div>' +
      '</div>'
    );
    var $colWrap = $section.find('.med-columns-wrap');
    var cols = section.columns || [];
    if (!cols.length) cols = [{ widgets: [] }];
    cols.forEach(function (col, ci) {
      $colWrap.append(buildColumnEl(col, si, ci));
    });
    $section.on('click', function (e) {
      if ($(e.target).closest('button').length) return;
      selectSection(si);
    });
    $section.find('.med-sec-del').on('click', function (e) { e.stopPropagation(); deleteSection(si); });
    $section.find('.med-sec-up').on('click',  function (e) { e.stopPropagation(); moveSectionUp(si); });
    $section.find('.med-sec-down').on('click',function (e) { e.stopPropagation(); moveSectionDown(si); });
    $section.find('.med-sec-dup').on('click', function (e) { e.stopPropagation(); duplicateSection(si); });
    return $section;
  }

  function buildColumnEl(col, si, ci) {
    var $col = $('<div class="med-column-el" data-si="' + si + '" data-ci="' + ci + '"></div>');
    (col.widgets || []).forEach(function (widget, wi) {
      $col.append(buildWidgetEl(widget, si, ci, wi));
    });
    $col.append('<div class="med-add-widget-ph">＋ Drop widget here</div>');
    $col[0].addEventListener('dragover',  function (e) { e.preventDefault(); $(this).addClass('drag-over'); });
    $col[0].addEventListener('dragleave', function ()  { $(this).removeClass('drag-over'); });
    $col[0].addEventListener('drop', function (e) {
      e.preventDefault(); $(this).removeClass('drag-over');
      var type = e.dataTransfer.getData('text/plain');
      if (type) dropWidgetInColumn(type, si, ci);
    });
    return $col;
  }

  function buildWidgetEl(widget, si, ci, wi) {
    var wDef  = getWidgetDef(widget.type);
    var label = wDef ? wDef.title : widget.type;
    var $el = $(
      '<div class="med-widget-el" data-si="' + si + '" data-ci="' + ci + '" data-wi="' + wi + '">' +
      '<span class="med-widget-label-badge">' + label + '</span>' +
      '<div class="med-widget-toolbar">' +
      '<button class="med-wid-up">↑</button>' +
      '<button class="med-wid-down">↓</button>' +
      '<button class="med-wid-dup">⧉</button>' +
      '<button class="med-del-btn med-wid-del">🗑</button>' +
      '</div>' +
      '<div class="med-widget-preview">' + renderWidgetPreview(widget) + '</div>' +
      '</div>'
    );
    $el.on('click', function (e) {
      if ($(e.target).closest('button').length) return;
      selectWidget(si, ci, wi);
    });
    $el.find('.med-wid-del').on('click',  function (e) { e.stopPropagation(); deleteWidget(si, ci, wi); });
    $el.find('.med-wid-up').on('click',   function (e) { e.stopPropagation(); moveWidgetUp(si, ci, wi); });
    $el.find('.med-wid-down').on('click', function (e) { e.stopPropagation(); moveWidgetDown(si, ci, wi); });
    $el.find('.med-wid-dup').on('click',  function (e) { e.stopPropagation(); duplicateWidget(si, ci, wi); });
    return $el;
  }

  function renderWidgetPreview(widget) {
    var s = widget.settings || {};
    switch (widget.type) {
      case 'heading':
        var tag = s.tag || 'h2';
        return '<' + tag + ' style="color:' + (s.color||'#333') + ';text-align:' + (s.align||'left') + ';margin:0;' + (s.size?'font-size:'+s.size+';':'') + '">' + (s.title||'Heading') + '</' + tag + '>';
      case 'text':
        return '<p style="color:' + (s.color||'#555') + ';text-align:' + (s.align||'left') + ';margin:0;' + (s.size?'font-size:'+s.size+';':'') + '">' + (s.content||'Text...').replace(/\n/g,'<br>') + '</p>';
      case 'image':
        return s.url
          ? '<img src="' + s.url + '" style="max-width:100%;max-height:180px;display:block;margin:0 auto;">'
          : '<div style="background:#f0f0f0;text-align:center;padding:20px;color:#aaa;font-size:12px;">No image selected</div>';
      case 'button':
        return '<div style="text-align:' + (s.align||'center') + '"><span style="background:' + (s.bg_color||'#0073aa') + ';color:' + (s.text_color||'#fff') + ';padding:' + (s.padding||'10px 20px') + ';border-radius:' + (s.border_radius||'4px') + ';display:inline-block;">' + (s.text||'Button') + '</span></div>';
      case 'spacer':
        return '<div style="background:repeating-linear-gradient(45deg,#f8f8f8,#f8f8f8 5px,#efefef 5px,#efefef 10px);height:' + (s.height||'50px') + ';border-radius:4px;"></div>';
      case 'hero':
        return '<div style="background:' + (s.bg_color||'#1e3a5f') + ';color:' + (s.text_color||'#fff') + ';padding:24px;text-align:center;border-radius:4px;">' +
          '<h2 style="margin:0 0 8px;">' + (s.title||'Hero Title') + '</h2>' +
          '<p style="margin:0;opacity:.8;font-size:13px;">' + (s.subtitle||'Subtitle') + '</p>' +
          (s.btn_text ? '<div style="margin-top:10px"><span style="background:#fff;color:#333;padding:6px 16px;border-radius:4px;display:inline-block;font-size:12px;">' + s.btn_text + '</span></div>' : '') +
          '</div>';
      case 'columns':
        var n = parseInt(s.columns||2), colsHtml = '';
        for (var i=0;i<n;i++) colsHtml += '<div style="flex:1;background:#f0f0f0;padding:8px;text-align:center;border-radius:2px;font-size:11px;">Col '+(i+1)+'</div>';
        return '<div style="display:flex;gap:6px;">' + colsHtml + '</div>';
      default:
        return '<div style="padding:10px;background:#f9f9f9;text-align:center;color:#999;font-size:12px;">' + widget.type + '</div>';
    }
  }

  function dropWidgetInColumn(type, si, ci) {
    var wDef = getWidgetDef(type);
    if (!wDef) return;
    var defaults = {};
    (wDef.controls||[]).forEach(function (c) { defaults[c.name] = c['default'] || ''; });
    state.layout[si].columns[ci].widgets.push({ type: type, settings: defaults });
    pushHistory();
    renderCanvas();
    selectWidget(si, ci, state.layout[si].columns[ci].widgets.length - 1);
  }

  function selectSection(si) {
    state.selected = { type: 'section', si: si };
    $('.med-section-el').removeClass('selected');
    $('.med-section-el[data-si="' + si + '"]').addClass('selected');
    $('.med-widget-el').removeClass('selected');
    showSectionControls(si);
    activateTab('section');
  }

  function selectWidget(si, ci, wi) {
    state.selected = { type: 'widget', si: si, ci: ci, wi: wi };
    $('.med-widget-el').removeClass('selected');
    $('.med-widget-el[data-si="' + si + '"][data-ci="' + ci + '"][data-wi="' + wi + '"]').addClass('selected');
    showWidgetControls(si, ci, wi);
    activateTab('widget');
  }

  function showWidgetControls(si, ci, wi) {
    var widget = state.layout[si] && state.layout[si].columns[ci] && state.layout[si].columns[ci].widgets[wi];
    if (!widget) return;
    var wDef = getWidgetDef(widget.type);
    if (!wDef) return;
    var $form = $('#med-controls-form').show().empty();
    $('#med-no-selection').hide();
    $form.append('<h3 style="font-size:13px;font-weight:700;margin:0 0 12px;color:#2d3748;">' + wDef.title + '</h3>');
    (wDef.controls||[]).forEach(function (control) {
      $form.append(buildControl(control, widget.settings, function (name, value) {
        widget.settings[name] = value;
        $('.med-widget-el[data-si="'+si+'"][data-ci="'+ci+'"][data-wi="'+wi+'"] .med-widget-preview').html(renderWidgetPreview(widget));
        state.dirty = true;
      }));
    });
  }

  function showSectionControls(si) {
    var section = state.layout[si];
    if (!section) return;
    if (!section.settings) section.settings = {};
    var controls = [
      { name: 'background_color', label: 'Background Color', type: 'color', 'default': '' },
      { name: 'padding',          label: 'Padding',          type: 'text',  'default': '40px 20px' },
      { name: 'columns_count',    label: 'Columns',          type: 'select','default': String(section.columns ? section.columns.length : 1), options: ['1','2','3','4'] },
    ];
    var $form = $('#med-controls-form').show().empty();
    $('#med-no-selection').hide();
    $form.append('<h3 style="font-size:13px;font-weight:700;margin:0 0 12px;color:#2d3748;">Section Settings</h3>');
    controls.forEach(function (control) {
      $form.append(buildControl(control, section.settings, function (name, value) {
        if (name === 'columns_count') {
          adjustColumns(si, parseInt(value));
        } else {
          section.settings[name] = value;
          var $sec = $('.med-section-el[data-si="' + si + '"]');
          if (name === 'background_color') $sec.css('background-color', value);
          if (name === 'padding')          $sec.css('padding', value);
        }
        state.dirty = true;
      }));
    });
  }

  function buildControl(control, settings, onChange) {
    var val = settings[control.name] !== undefined ? settings[control.name] : (control['default'] || '');
    var $group = $('<div class="med-control-group"></div>');
    $group.append('<label class="med-control-label">' + control.label + '</label>');
    var $input;
    if (control.type === 'select') {
      $input = $('<select class="med-control-select"></select>');
      (control.options||[]).forEach(function (opt) {
        $input.append('<option value="' + opt + '"' + (val === opt ? ' selected' : '') + '>' + cap(opt) + '</option>');
      });
      $input.on('change', function () { onChange(control.name, $(this).val()); });
      $group.append($input);
    } else if (control.type === 'textarea') {
      $input = $('<textarea class="med-control-textarea"></textarea>').val(val);
      $input.on('input', function () { onChange(control.name, $(this).val()); });
      $group.append($input);
    } else if (control.type === 'color') {
      var $wrap = $('<div class="med-control-color-wrap"></div>');
      var safeVal = val || '#000000';
      var $col = $('<input type="color" class="med-control-color">').val(safeVal);
      var $txt = $('<input type="text" class="med-control-input med-control-color-text">').val(val);
      $col.on('input', function () { $txt.val($(this).val()); onChange(control.name, $(this).val()); });
      $txt.on('input', function () {
        var v = $(this).val();
        if (/^#[0-9a-fA-F]{6}$/.test(v)) { $col.val(v); onChange(control.name, v); }
      });
      $wrap.append($col, $txt);
      $group.append($wrap);
    } else if (control.type === 'image') {
      var $wrap2 = $('<div></div>');
      var $btn = $('<button type="button" class="med-image-btn">Select Image</button>');
      var $prev = $('<div></div>');
      if (val) $prev.html('<img src="' + val + '" class="med-image-preview">');
      $btn.on('click', function () {
        if (typeof wp !== 'undefined' && wp.media) {
          var frame = wp.media({ title: 'Select Image', button: { text: 'Use Image' }, multiple: false });
          frame.on('select', function () {
            var att = frame.state().get('selection').first().toJSON();
            onChange(control.name, att.url);
            $prev.html('<img src="' + att.url + '" class="med-image-preview">');
          });
          frame.open();
        } else {
          var url = prompt('Image URL:');
          if (url) { onChange(control.name, url); $prev.html('<img src="' + url + '" class="med-image-preview">'); }
        }
      });
      $wrap2.append($btn, $prev);
      $group.append($wrap2);
    } else {
      $input = $('<input type="text" class="med-control-input">').val(val);
      $input.on('input', function () { onChange(control.name, $(this).val()); });
      $group.append($input);
    }
    return $group;
  }

  function addSection() {
    var colCount = parseInt(prompt('Number of columns? (1-4)', '1') || '1');
    if (isNaN(colCount) || colCount < 1) colCount = 1;
    if (colCount > 4) colCount = 4;
    var cols = [];
    for (var i = 0; i < colCount; i++) cols.push({ widgets: [] });
    state.layout.push({ settings: { background_color: '', padding: '40px 20px' }, columns: cols });
    pushHistory();
    renderCanvas();
    selectSection(state.layout.length - 1);
  }

  function deleteSection(si) {
    if (!confirm('Delete this section and all its content?')) return;
    state.layout.splice(si, 1);
    state.selected = null;
    $('#med-controls-form').hide(); $('#med-no-selection').show();
    pushHistory(); renderCanvas();
  }

  function moveSectionUp(si) {
    if (si <= 0) return;
    var tmp = state.layout[si]; state.layout[si] = state.layout[si-1]; state.layout[si-1] = tmp;
    pushHistory(); renderCanvas();
  }

  function moveSectionDown(si) {
    if (si >= state.layout.length - 1) return;
    var tmp = state.layout[si]; state.layout[si] = state.layout[si+1]; state.layout[si+1] = tmp;
    pushHistory(); renderCanvas();
  }

  function duplicateSection(si) {
    state.layout.splice(si + 1, 0, JSON.parse(JSON.stringify(state.layout[si])));
    pushHistory(); renderCanvas();
  }

  function adjustColumns(si, count) {
    var section = state.layout[si];
    while (section.columns.length < count) section.columns.push({ widgets: [] });
    while (section.columns.length > count) section.columns.pop();
    renderCanvas();
  }

  function deleteWidget(si, ci, wi) {
    state.layout[si].columns[ci].widgets.splice(wi, 1);
    state.selected = null;
    $('#med-controls-form').hide(); $('#med-no-selection').show();
    pushHistory(); renderCanvas();
  }

  function moveWidgetUp(si, ci, wi) {
    if (wi <= 0) return;
    var arr = state.layout[si].columns[ci].widgets;
    var tmp = arr[wi]; arr[wi] = arr[wi-1]; arr[wi-1] = tmp;
    pushHistory(); renderCanvas();
  }

  function moveWidgetDown(si, ci, wi) {
    var arr = state.layout[si].columns[ci].widgets;
    if (wi >= arr.length - 1) return;
    var tmp = arr[wi]; arr[wi] = arr[wi+1]; arr[wi+1] = tmp;
    pushHistory(); renderCanvas();
  }

  function duplicateWidget(si, ci, wi) {
    var arr = state.layout[si].columns[ci].widgets;
    arr.splice(wi + 1, 0, JSON.parse(JSON.stringify(arr[wi])));
    pushHistory(); renderCanvas();
  }

  function initSortables() {
    $('.med-column-el').sortable({
      connectWith: '.med-column-el',
      items: '.med-widget-el',
      placeholder: 'med-sort-placeholder',
      tolerance: 'pointer',
      start: function (e, ui) {
        ui.placeholder.css({ height: ui.item.outerHeight(), display: 'block' });
      },
      update: function () { syncLayoutFromDOM(); },
    });
  }

  function syncLayoutFromDOM() {
    var snapshot = JSON.parse(JSON.stringify(state.layout));
    state.layout.forEach(function (section, si) {
      section.columns.forEach(function (col, ci) {
        var newWidgets = [];
        $('.med-column-el[data-si="'+si+'"][data-ci="'+ci+'"] > .med-widget-el').each(function () {
          var osi = parseInt($(this).data('si'));
          var oci = parseInt($(this).data('ci'));
          var owi = parseInt($(this).data('wi'));
          if (snapshot[osi] && snapshot[osi].columns[oci]) {
            var w = snapshot[osi].columns[oci].widgets[owi];
            if (w) newWidgets.push(JSON.parse(JSON.stringify(w)));
          }
        });
        col.widgets = newWidgets;
      });
    });
    pushHistory(); renderCanvas();
  }

  function saveLayout() {
    $.post(MED_Config.ajax_url, {
      action: 'med_save_layout',
      nonce: MED_Config.nonce,
      post_id: state.postId,
      layout: JSON.stringify(state.layout),
    }, function (res) {
      if (res.success) {
        showToast('Layout saved!', 'success');
        state.dirty = false;
      } else {
        showToast('Save failed. Please try again.', 'error');
      }
    }).fail(function () {
      showToast('Network error. Save failed.', 'error');
    });
  }

  function bindTopbar() {
    $('#med-btn-save').on('click', saveLayout);
    $('#med-btn-undo').on('click', undo);
    $('#med-btn-redo').on('click', redo);
    $('#med-add-section').on('click', addSection);
    $('#med-page-switcher').on('change', function () {
      var pid = parseInt($(this).val());
      if (pid) window.location.href = MED_Config.ajax_url.replace('admin-ajax.php', 'admin.php') + '?page=my-element-design&post_id=' + pid;
    });
    $(document).on('keydown', function (e) {
      if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); saveLayout(); }
      if ((e.ctrlKey || e.metaKey) && !e.shiftKey && e.key === 'z') { e.preventDefault(); undo(); }
      if ((e.ctrlKey || e.metaKey) && (e.key === 'y' || (e.shiftKey && e.key === 'z'))) { e.preventDefault(); redo(); }
    });
  }

  function bindDeviceBtns() {
    $('.med-device-btn').on('click', function () {
      $('.med-device-btn').removeClass('active');
      $(this).addClass('active');
      $('#med-canvas')
        .removeClass('device-desktop device-tablet device-mobile')
        .addClass('device-' + $(this).data('device'));
    });
  }

  function bindPanelTabs() {
    $('#med-panel-tab-widget').on('click',  function () { activateTab('widget'); });
    $('#med-panel-tab-section').on('click', function () { activateTab('section'); });
    $('#med-panel-tab-page').on('click',    function () { activateTab('page'); });
  }

  function activateTab(tab) {
    $('.med-tab').removeClass('active');
    $('#med-panel-tab-' + tab).addClass('active');
    if (tab === 'section' && state.selected) {
      var si = state.selected.si;
      if (si !== undefined) showSectionControls(si);
    } else if (tab === 'widget' && state.selected && state.selected.type === 'widget') {
      showWidgetControls(state.selected.si, state.selected.ci, state.selected.wi);
    } else if (tab === 'page') {
      $('#med-no-selection').hide();
      var $form = $('#med-controls-form').show().empty();
      $form.append('<h3 style="font-size:13px;font-weight:700;margin:0 0 12px;">Page Info</h3>');
      $form.append('<p style="color:#718096;font-size:12px;">Post ID: ' + (state.postId || 'unsaved') + '</p>');
      $form.append('<p style="color:#718096;font-size:12px;margin-top:6px;">Sections: ' + state.layout.length + '</p>');
    }
  }

  function pushHistory() {
    state.history = state.history.slice(0, state.historyIdx + 1);
    state.history.push(JSON.stringify(state.layout));
    state.historyIdx = state.history.length - 1;
  }

  function undo() {
    if (state.historyIdx <= 0) return;
    state.historyIdx--;
    state.layout = JSON.parse(state.history[state.historyIdx]);
    renderCanvas();
  }

  function redo() {
    if (state.historyIdx >= state.history.length - 1) return;
    state.historyIdx++;
    state.layout = JSON.parse(state.history[state.historyIdx]);
    renderCanvas();
  }

  function showToast(msg, type) {
    var $t = $('#med-toast').text(msg).removeClass('success error').addClass(type || '').show();
    clearTimeout(window._medToastTimer);
    window._medToastTimer = setTimeout(function () { $t.fadeOut(400, function () { $(this).hide().removeClass('success error'); }); }, 3000);
  }

  function getWidgetDef(type) {
    for (var i = 0; i < state.widgets.length; i++) {
      if (state.widgets[i].type === type) return state.widgets[i];
    }
    return null;
  }

  function cap(str) { return str.charAt(0).toUpperCase() + str.slice(1); }

})(jQuery);
