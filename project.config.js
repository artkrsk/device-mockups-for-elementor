import process from 'node:process'

export default {
  slug: 'device-mockups-for-elementor',
  versionConstant: 'ARTS_DEVICE_MOCKUPS_PLUGIN_VERSION',
  defineKey: '__ARTS_DEVICE_MOCKUPS_VERSION__',
  esbuildTarget: 'es2018',
  entry: { ts: './src/ts/index.ts', sass: './src/styles/index.scss' },
  bundles: [{ name: 'editor', entry: './src/ts/editor.ts' }],
  bannerLines: [],
  zip: { budgetMb: 0.5 },
  paths: { php: './src/php', plugin: './src/wordpress-plugin', dist: './dist' },
  // Machine-specific: the Local site's plugin dir, from the gitignored .env (DEV_TARGET)
  devTarget: process.env.DEV_TARGET ?? null,
  // null = derived from the slug (collision-proof across sibling plugins)
  vendor: { autoloaderOnly: true, autoloaderSuffix: null },
  blueprint: null
}
