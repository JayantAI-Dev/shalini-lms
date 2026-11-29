(() => {
  'use strict';
  const editor = document.getElementById('sr-page-content-editor');
  if (!editor) return;

  editor.addEventListener('click', event => {
    const button = event.target.closest('[data-select-image], [data-reset-content]');
    if (!button) return;

    const field = button.closest('[data-content-field]');
    const input = field.querySelector('[data-content-value]');
    const preview = field.querySelector('[data-image-preview]');
    if (button.hasAttribute('data-reset-content')) {
      input.value = input.dataset.original ? JSON.parse(input.dataset.original) : '';
      if (preview) {
        preview.src = input.dataset.originalImage;
        preview.alt = input.dataset.originalAlt;
      }
      return;
    }

    if (!window.wp?.media) return;
    const frame = wp.media({
      title: 'Select an image for this field',
      button: {text: 'Use this image'},
      library: {type: 'image'},
      multiple: false,
    });
    frame.on('select', () => {
      const attachment = frame.state().get('selection').first().toJSON();
      input.value = attachment.id;
      preview.src = attachment.sizes?.thumbnail?.url || attachment.url;
      preview.alt = attachment.alt || '';
    });
    frame.open();
  });
})();
