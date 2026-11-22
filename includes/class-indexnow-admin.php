<?php
namespace IndexNow;

if (!defined('ABSPATH')) {
	exit;
}

final class Admin {

	private const OPTION_KEY = 'indexnow_options';
	private const NONCE = 'indexnow_save';

	public static function init(): void {
		add_action('admin_menu', [__CLASS__, 'menu']);
		add_action('admin_init', [__CLASS__, 'handle_post']);
	}

	public static function menu(): void {
		add_options_page(
			'IndexNow',
			'IndexNow',
			'manage_options',
			'indexnow',
			[__CLASS__, 'render']
		);
	}

	public static function handle_post(): void {
		if (
			empty($_POST['indexnow_submit']) ||
			!current_user_can('manage_options')
		) {
			return;
		}

		check_admin_referer(self::NONCE);

		// IndexNow keys are 8 to 128 characters: letters, digits and dashes only.
		$key = preg_replace('/[^A-Za-z0-9-]/', '', sanitize_text_field(wp_unslash($_POST['key'] ?? '')));
		if (!is_string($key) || strlen($key) < 8 || strlen($key) > 128) {
			return;
		}

		$options = [
			'key' => $key,
		];

		update_option(self::OPTION_KEY, $options, false);
	}

	public static function render(): void {
		$options = get_option(self::OPTION_KEY, []);
		?>
		<div class="wrap">
			<h1>IndexNow</h1>
			<form method="post">
				<?php wp_nonce_field(self::NONCE); ?>
				<table class="form-table">
					<tr>
						<th>IndexNow Key</th>
						<td>
							<input type="text" name="key" value="<?php echo esc_attr($options['key'] ?? ''); ?>" class="regular-text">
						</td>
					</tr>
				</table>
				<p>
					<button class="button button-primary" name="indexnow_submit">Save</button>
				</p>
			</form>
		</div>
		<?php
	}
}
