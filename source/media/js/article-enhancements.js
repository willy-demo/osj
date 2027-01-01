(() => {
  'use strict';
  const copyButtons = document.querySelectorAll('[data-os-copy-link]');
  copyButtons.forEach((button) => {
    button.addEventListener('click', async () => {
      const value = button.getAttribute('data-copy-text') || window.location.href;
      const status = document.querySelector('[data-os-copy-status]');
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(value);
        } else {
          const field = document.createElement('textarea');
          field.value = value;
          field.setAttribute('readonly', '');
          field.style.position = 'absolute';
          field.style.insetInlineStart = '-9999px';
          document.body.appendChild(field);
          let copied = false;
          try {
            field.select();
            copied = document.execCommand('copy');
          } finally {
            field.remove();
          }
          if (!copied) throw new Error('Copy command failed');
        }
        if (status) status.textContent = button.getAttribute('data-success-text') || 'Link copied';
      } catch (error) {
        if (status) status.textContent = button.getAttribute('data-failure-text') || 'Unable to copy link';
      }
    });
  });

  // Native, dependency-free article image gallery. Only images inside the
  // article body participate; linked non-image resources retain their links.
  const articleBody = document.querySelector('.os-article__body');
  if (articleBody) {
    const galleryImages = Array.from(articleBody.querySelectorAll('img')).filter((image) => {
      const source = image.currentSrc || image.getAttribute('src') || '';
      if (!source || source.startsWith('data:')) return false;
      const anchor = image.closest('a');
      if (!anchor) return true;
      const href = anchor.getAttribute('href') || '';
      return /\.(?:avif|gif|jpe?g|png|webp|bmp|svg)(?:[?#].*)?$/i.test(href) || href === source;
    });

    if (galleryImages.length) {
      const labels = {
        dialog: articleBody.getAttribute('data-os-gallery-label') || 'Image gallery',
        close: articleBody.getAttribute('data-os-gallery-close') || 'Close image',
        previous: articleBody.getAttribute('data-os-gallery-previous') || 'Previous image',
        next: articleBody.getAttribute('data-os-gallery-next') || 'Next image'
      };
      const dialog = document.createElement('dialog');
      dialog.className = 'os-gallery';
      dialog.setAttribute('aria-label', labels.dialog);
      dialog.innerHTML = '<div class="os-gallery__panel"><button type="button" class="os-gallery__close" data-gallery-close></button><button type="button" class="os-gallery__previous" data-gallery-previous></button><figure class="os-gallery__figure"><img class="os-gallery__image" alt=""><figcaption class="os-gallery__caption"></figcaption></figure><button type="button" class="os-gallery__next" data-gallery-next></button></div>';
      const closeButton = dialog.querySelector('[data-gallery-close]');
      const previousButton = dialog.querySelector('[data-gallery-previous]');
      const nextButton = dialog.querySelector('[data-gallery-next]');
      const dialogImage = dialog.querySelector('.os-gallery__image');
      const caption = dialog.querySelector('.os-gallery__caption');
      closeButton.textContent = '×';
      previousButton.textContent = '‹';
      nextButton.textContent = '›';
      closeButton.setAttribute('aria-label', labels.close);
      previousButton.setAttribute('aria-label', labels.previous);
      nextButton.setAttribute('aria-label', labels.next);
      document.body.appendChild(dialog);

      let activeIndex = 0;
      let returnFocus = null;
      const showImage = (index) => {
        activeIndex = (index + galleryImages.length) % galleryImages.length;
        const sourceImage = galleryImages[activeIndex];
        const anchor = sourceImage.closest('a');
        const href = anchor && anchor.getAttribute('href');
        dialogImage.src = href && (/\.(?:avif|gif|jpe?g|png|webp|bmp|svg)(?:[?#].*)?$/i.test(href) || href === sourceImage.getAttribute('src'))
          ? href : (sourceImage.currentSrc || sourceImage.src);
        dialogImage.alt = sourceImage.alt || '';
        const figure = sourceImage.closest('figure');
        const sourceCaption = figure && figure.querySelector('figcaption');
        caption.textContent = (sourceCaption && sourceCaption.textContent.trim()) || sourceImage.getAttribute('data-caption') || sourceImage.getAttribute('title') || '';
        caption.hidden = !caption.textContent;
        const multiple = galleryImages.length > 1;
        previousButton.hidden = !multiple;
        nextButton.hidden = !multiple;
      };
      const openImage = (index, trigger) => {
        returnFocus = trigger;
        showImage(index);
        if (typeof dialog.showModal === 'function') dialog.showModal();
        else dialog.setAttribute('open', '');
        closeButton.focus();
      };
      const restoreTriggerFocus = () => {
        const trigger = returnFocus;
        returnFocus = null;
        if (trigger && typeof trigger.focus === 'function') trigger.focus();
      };
      const closeDialog = () => {
        if (typeof dialog.close === 'function' && dialog.open) dialog.close();
        else {
          dialog.removeAttribute('open');
          restoreTriggerFocus();
        }
      };
      // Native dialog closes on Escape independently of the close button.
      // Restore focus for that path as well as for the non-dialog fallback.
      dialog.addEventListener('close', restoreTriggerFocus);
      closeButton.addEventListener('click', closeDialog);
      previousButton.addEventListener('click', () => showImage(activeIndex - 1));
      nextButton.addEventListener('click', () => showImage(activeIndex + 1));
      dialog.addEventListener('click', (event) => {
        if (event.target === dialog) closeDialog();
      });
      dialog.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && typeof dialog.close !== 'function') {
          event.preventDefault();
          closeDialog();
        } else if (event.key === 'ArrowLeft' && galleryImages.length > 1) {
          event.preventDefault();
          showImage(activeIndex - 1);
        } else if (event.key === 'ArrowRight' && galleryImages.length > 1) {
          event.preventDefault();
          showImage(activeIndex + 1);
        }
      });
      galleryImages.forEach((image, index) => {
        image.classList.add('os-gallery__trigger');
        image.setAttribute('tabindex', '0');
        image.setAttribute('role', 'button');
        image.setAttribute('aria-label', image.alt ? `${image.alt} — ${labels.dialog}` : labels.dialog);
        image.addEventListener('click', (event) => {
          const anchor = image.closest('a');
          if (anchor) event.preventDefault();
          openImage(index, image);
        });
        image.addEventListener('keydown', (event) => {
          if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            openImage(index, image);
          }
        });
      });
    }
  }
})();
