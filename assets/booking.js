/**
 * Shows the Smarfle booking form in a page or on top of it, gives it the height it asks for, and opens the thank-you
 * page after a booking.
 */
(() => {
  const ORIGIN = 'https://www.smarfle.com';
  const MAX_HEIGHT = 6000;

  if (window.smarfleBookingLoaded) {
    return;
  }
  window.smarfleBookingLoaded = true;

  // Only the form itself is heard: its address and its window must both match.
  window.addEventListener('message', (event) => {
    if (event.origin !== ORIGIN || !event.data) {
      return;
    }
    const frame = Array.from(document.querySelectorAll('iframe[data-smarfle-booking]')).find(
      (item) => item.contentWindow === event.source,
    );
    if (!frame) {
      return;
    }

    if (event.data.type === 'smarfle-embed-height') {
      const height = Math.min(Math.ceil(Number(event.data.height) || 0), MAX_HEIGHT);
      if (height > 0) {
        frame.style.height = `${height}px`;
      }
    }

    if (event.data.type === 'smarfle-embed-booked') {
      const status = event.data.status === 'scheduled' ? 'scheduled' : 'requested';
      frame.dispatchEvent(new CustomEvent('smarfle:booked', { bubbles: true, detail: { status } }));
      if (frame.dataset.thankYou) {
        window.location.assign(frame.dataset.thankYou);
      }
    }
  });

  const load = () => {
    document.querySelectorAll('iframe[data-smarfle-booking]:not([src])').forEach((frame) => {
      frame.src = frame.dataset.smarfleBooking;
    });
  };

  const open = (button) => {
    const dialog = document.createElement('dialog');
    const close = document.createElement('button');
    const frame = document.createElement('iframe');

    dialog.className = 'smarfle-booking-dialog';
    dialog.setAttribute('aria-label', button.dataset.formTitle);
    close.type = 'button';
    close.className = 'smarfle-booking-close';
    close.setAttribute('aria-label', button.dataset.closeText);
    close.textContent = '\u00d7';
    frame.title = button.dataset.formTitle;
    frame.dataset.smarfleBooking = button.dataset.smarfleBookingOpen;
    if (button.dataset.thankYou) {
      frame.dataset.thankYou = button.dataset.thankYou;
    }

    close.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
      if (event.target === dialog) {
        dialog.close();
      }
    });
    dialog.addEventListener('close', () => dialog.remove());

    dialog.append(close, frame);
    document.body.append(dialog);
    dialog.showModal();
    load();
  };

  // A click with a key held down still opens the booking page in a new tab.
  document.addEventListener('click', (event) => {
    const button = event.target instanceof Element && event.target.closest('[data-smarfle-booking-open]');
    if (!button || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }
    event.preventDefault();
    open(button);
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', load);
  } else {
    load();
  }
})();
