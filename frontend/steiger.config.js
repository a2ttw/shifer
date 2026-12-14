import { defineConfig } from 'steiger'
import fsd from '@feature-sliced/steiger-plugin'

export default defineConfig([
  ...fsd.configs.recommended,
  {
    files: ['./src/**'],
    rules: {
      'fsd/no-layer-public-api': 'off',
      'fsd/no-reserved-folder-names': 'off',
      'fsd/no-segmentless-slices': 'off',
      'fsd/segments-by-purpose': 'off',
    },
  },
])
