module.exports = {
  root: true,
     "env": {
        "node": true,
        "browser": true,
        "amd": true,
        "es6": true
    },
  parser: 'vue-eslint-parser',
  parserOptions: {
    parser: '@babel/eslint-parser',
    ecmaVersion: 2018,
    sourceType: 'module'
  },
  extends: [
    'plugin:vue/recommended',
    'standard'
  ],
  rules: {
    'vue/max-attributes-per-line': 'off'
  }
}
