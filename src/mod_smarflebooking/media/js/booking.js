/**
 * Smarfle Booking: shows the booking form, gives it the height it asks for, and opens the thank-you page after a booking.
 *
 * @copyright  (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */
(() => {
  'use strict';

  const ORIGIN = 'https://www.smarfle.com';
  const frames = () => Array.from(document.querySelectorAll('iframe[data-smarfle-booking]'));

  // Only the form itself is heard: its address and its window must both match.
  window.addEventListener('message', (event) => {
    if (event.origin !== ORIGIN || !event.data) return;
    const frame = frames().find((f) => f.contentWindow === event.source);
    if (!frame) return;

    if (event.data.type === 'smarfle-embed-height') {
      const height = Math.min(Math.ceil(Number(event.data.height) || 0), 6000);
      if (height > 0) frame.style.height = `${height}px`;
    }

    if (event.data.type === 'smarfle-embed-booked') {
      const status = event.data.status === 'scheduled' ? 'scheduled' : 'requested';
      frame.dispatchEvent(new CustomEvent('smarfle:booked', { bubbles: true, detail: { status } }));
      if (frame.dataset.thankYou) window.location.assign(frame.dataset.thankYou);
    }
  });

  const start = () => frames().forEach((frame) => {
    if (!frame.getAttribute('src')) frame.src = frame.dataset.smarfleBooking;
  });

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
