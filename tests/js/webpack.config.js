// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

'use strict';

const path = require('path');

process.env.SKIP_MANIFEST = 'true';

const rootDir = path.resolve(__dirname, '../..');
const createWebpackConfig = require(path.resolve(rootDir, 'webpack.config'));
const webpackConfig = createWebpackConfig(null, { watch: false });

webpackConfig.devtool = 'inline-source-map';
webpackConfig.entry = path.resolve(__dirname, 'index.ts');
webpackConfig.mode = 'development';
webpackConfig.optimization = {
  runtimeChunk: false,
  splitChunks: false,
};
webpackConfig.output = {
  ...webpackConfig.output,
  filename: 'bundle.js',
  path: path.resolve(rootDir, 'public/assets/tests/js'),
};

module.exports = webpackConfig;
