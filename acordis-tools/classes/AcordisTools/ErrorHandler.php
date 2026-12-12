<?php
namespace FuriousTools;

if (!defined('ABSPATH')) {exit;}

/**
 * Debugging helpers that work without changing PHP's runtime configuration (no ini_set/error_reporting calls):
 * - Logging: writes PHP warnings/notices to the server's PHP error log via error_log()
 * - Display: collects PHP warnings/notices and shows them in a panel visible only to administrators
 *
 * The handler always returns false, so PHP's own error handling (and any server-level logging/display) still runs.
 * Fatal errors are not handled here; WordPress's fatal error handler and recovery mode already cover those.
 */
class ErrorHandler {
	const MAX_ERRORS = 100;

	private $log;
	private $display;
	private $errors = [];
	private $previous_handler;

	private static $labels = [
		E_WARNING => 'Warning',
		E_NOTICE => 'Notice',
		E_USER_ERROR => 'User Error',
		E_USER_WARNING => 'User Warning',
		E_USER_NOTICE => 'User Notice',
		E_DEPRECATED => 'Deprecated',
		E_USER_DEPRECATED => 'User Deprecated',
		E_RECOVERABLE_ERROR => 'Recoverable Error',
	];

	public function __construct(bool $log, bool $display) {
		// Don't duplicate entries if PHP is already logging errors on its own
		$this->log = $log && !ini_get('log_errors');
		$this->display = $display;

		if (!$this->log && !$this->display) return;

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- Opt-in debugging feature; chains to any previous handler.
		$this->previous_handler = set_error_handler([$this, 'handle']);

		if ($this->display) {
			add_action('wp_footer', [$this, 'render'], PHP_INT_MAX);
			add_action('admin_footer', [$this, 'render'], PHP_INT_MAX);
			add_action('wp_enqueue_scripts', [$this, 'enqueue_style']);
			add_action('admin_enqueue_scripts', [$this, 'enqueue_style']);
		}
	}

	public function handle($errno, $errstr, $errfile = '', $errline = 0) {
		// Respect error_reporting() and the @ suppression operator. This only reads the current level; it never changes it.
		if (error_reporting() & $errno) { // phpcs:ignore PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall, WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting
			$label = self::$labels[$errno] ?? 'Error';

			if ($this->log) {
				// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Opt-in "Log PHP errors" setting.
				error_log("PHP {$label}: {$errstr} in {$errfile} on line {$errline}");
			}

			if ($this->display) {
				$key = md5($errno . $errfile . $errline . $errstr);
				if (isset($this->errors[$key])) {
					$this->errors[$key]['count']++;
				} elseif (count($this->errors) < self::MAX_ERRORS) {
					$this->errors[$key] = [
						'type' => $label,
						'message' => $errstr,
						'file' => $errfile,
						'line' => $errline,
						'count' => 1,
					];
				}
			}
		}

		if ($this->previous_handler) {
			return call_user_func($this->previous_handler, $errno, $errstr, $errfile, $errline);
		}
		return false; // Continue with PHP's standard error handling
	}

	private function can_view() {
		return !empty($this->errors) && function_exists('current_user_can') && current_user_can('manage_options');
	}

	public function enqueue_style() {
		if (!current_user_can('manage_options')) return;
		wp_enqueue_style('furious-tools-error-panel', plugins_url('../../css/error-panel.css', __FILE__), [], FURIOUSTOOLS_VERSION);
	}

	public function render() {
		if (!$this->can_view()) return;

		$total = array_sum(array_column($this->errors, 'count'));
		$root = wp_normalize_path(ABSPATH);
?>
		<details id="furious-tools-errors">
			<summary><?php echo esc_html(sprintf('PHP errors on this page: %d', $total)); ?></summary>
			<ol>
			<?php foreach ($this->errors as $error) :
				$file = str_replace($root, '', wp_normalize_path($error['file']));
			?>
				<li>
					<strong><?php echo esc_html($error['type']); ?>:</strong>
					<?php echo esc_html($error['message']); ?>
					<code><?php echo esc_html("{$file}:{$error['line']}"); ?></code>
					<?php if ($error['count'] > 1) : ?><em>&times;<?php echo (int) $error['count']; ?></em><?php endif; ?>
				</li>
			<?php endforeach; ?>
			</ol>
		</details>
<?php
	}
}
