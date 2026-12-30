// Usage: npm i -g @wp-playground/cli, then node tests/local.js   (serves the working copy at http://127.0.0.1:9400 and runs the status tests)
const fs = require('fs'), path = require('path'), os = require('os'), { spawn } = require('child_process');
const root = path.resolve(__dirname, '..');
const blueprint = JSON.parse(fs.readFileSync(path.join(root, 'blueprint.json')));
blueprint.steps = blueprint.steps.flatMap((step) => {
	const data = step.pluginData || step.themeData;
	if (!data || data.resource !== 'git:directory') return [step];
	return step.pluginData
		? [{ step: 'activatePlugin', pluginPath: 'safespace-core/safespace-core.php' }]
		: [{ step: 'activateTheme', themeFolderName: 'safespace-theme' }];
});
blueprint.steps.push({ step: 'runPHP', code: fs.readFileSync(path.join(__dirname, 'status-test.php'), 'utf8') });
const file = path.join(os.tmpdir(), 'safespace-local-blueprint.json');
fs.writeFileSync(file, JSON.stringify(blueprint));
const q = (s) => `"${s}"`;
spawn('wp-playground-cli', ['server', '--port=9400', q(`--blueprint=${file}`),
	'--mount-dir', q(path.join(root, 'safespace-core')), '/wordpress/wp-content/plugins/safespace-core',
	'--mount-dir', q(path.join(root, 'safespace-theme')), '/wordpress/wp-content/themes/safespace-theme',
], { stdio: 'inherit', shell: true });
