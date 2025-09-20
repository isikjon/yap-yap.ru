/* eslint-env node */
require("@rushstack/eslint-patch/modern-module-resolution");

module.exports = {
	root: true,
	extends: [
		"plugin:vue/vue3-essential",
		"eslint:recommended",
		"@vue/eslint-config-typescript",
		"plugin:import/typescript",
		"@vue/eslint-config-prettier/skip-formatting",
	],
	parserOptions: {
		ecmaVersion: "latest",
	},
	ignorePatterns: [
		"package.json",
		"tsconfig.app.json",
		"tsconfig.cjs.json",
		"tsconfig.json",
		"tsconfig.node.json",
		"node_modules/**/*",
	],
	env: {
		node: true,
	},
	rules: {
		"vue/multi-word-component-names": "off",
		"no-console": ["warn", { allow: ["error"] }],
	},
};
