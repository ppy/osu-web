// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

import '@hotwired/turbo';
import { hideLoadingOverlay, showLoadingOverlay } from 'utils/loading-overlay';
import { reloadPage } from 'utils/turbolinks';

Turbo.config.drive.progressBarDelay = 0;

let nextHash = '';

// loading animation overlay
window.addEventListener('pageshow', (event) => {
  if (event.persisted) {
    hideLoadingOverlay();
  }
});
document.addEventListener('turbo:visit', showLoadingOverlay);
document.addEventListener('turbo:before-cache', hideLoadingOverlay);
document.addEventListener('turbo:load', hideLoadingOverlay);
// only for forms handled by turbo. jquery-ujs forms are handled separately
document.addEventListener('turbo:submit-start', (e) => {
  if (e.detail.formSubmission.formElement.dataset.loadingOverlay !== '0') {
    showLoadingOverlay();
  }
});
document.addEventListener('turbo:submit-end', hideLoadingOverlay);
document.addEventListener('turbo:submit-end', (e) => {
  if (e.detail.success && e.detail.formSubmission.formElement.dataset.reloadOnSuccess === '1') {
    reloadPage();
  }
});

document.addEventListener('turbo:fetch-request-error', () => {
  nextHash = '';
});

document.addEventListener('turbo:before-fetch-response', (e) => {
  if (e.detail.fetchResponse.header('x-turbo-action') === 'redirect') {
    e.preventDefault();
    e.detail.fetchResponse.responseText.then((url) => {
      const [currentUrlBase, urlBase] = [document.location.href, url].map((u) => u.replace(/#.*/, ''));

      if (currentUrlBase === urlBase) {
        // a normal/advance visit to same url won't reload the page
        Turbo.visit(url, { action: 'replace' });
      } else {
        const newUrl = new URL(url);
        if (newUrl.hash === '' && nextHash !== '') {
          newUrl.hash = nextHash;
          nextHash = '';
        }
        Turbo.visit(newUrl.toString());
      }
    });
  }
});

// disable turbo navigation for old webs
document.addEventListener('turbo:click', (event) => {
  const currentUrl = document.location.href;
  const targetUrl = event.detail.url;

  if (currentUrl === targetUrl) {
    return;
  }

  // work around anchor links not correctly detected
  // reference: https://github.com/hotwired/turbo/pull/1285#discussion_r2799488011
  if (currentUrl.replace(/#.*/, '') === targetUrl.replace(/#.*/, '')) {
    event.preventDefault();
    return;
  }

  const url = new URL(targetUrl);
  nextHash = url.hash;

  if (
    url.origin === Turbo.session.navigator.rootLocation.origin
    && url.pathname.match(/^\/(?:(?:api|d|osu|p|ss|web)\/|(?:beatmapsets|scores(?:\/[^\d]+)?)\/\d+\/download(?:\?|$))/) === null
  ) {
    return;
  }

  event.preventDefault();
});
