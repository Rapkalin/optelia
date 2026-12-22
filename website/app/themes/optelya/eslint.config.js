// Same net as GitHub's CodeQL (unused code, dead or doubtful expressions), run before the commit.
const js = require('@eslint/js');
const globals = require('globals');

module.exports = [
    { ignores: ['dist/'] },
    js.configs.recommended,
    {
        linterOptions: { reportUnusedDisableDirectives: 'error' },
        rules: {
            'array-callback-return': 'error',
            eqeqeq: 'error',
            'no-self-compare': 'error',
            'no-shadow': 'error',
            'no-unmodified-loop-condition': 'error',
            'no-unreachable-loop': 'error',
            'no-unused-expressions': 'error',
            'no-unused-vars': ['error', { args: 'all', caughtErrors: 'all' }],
            'no-use-before-define': ['error', { functions: false }],
            'no-useless-assignment': 'error',
            'no-var': 'error',
            'prefer-const': 'error',
        },
    },
    { files: ['assets/scripts/**/*.js'], languageOptions: { sourceType: 'module', globals: globals.browser } },
    { files: ['*.config.js'], languageOptions: { sourceType: 'commonjs', globals: globals.node } },
];
