// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

'use strict';

module.exports = {
  browser: 'headlessChrome',
  helpers: ['tests/js/globals.js'],
  specDir: '.',
  specFiles: ['public/assets/tests/js/bundle.js'],
  srcDir: '.',
  srcFiles: [],
};
