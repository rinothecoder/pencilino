<?php
/**
 * Pencilino admin: Features tab: Access (who may edit, comment, and use Focus mode and Dev mode), Notifications and Hidden status.
 *
 * @package Pencilino
 */

defined( 'ABSPATH' ) || exit;

final class Pencil_Admin_Features {
	public static function render() {
		$hidden_on     = Pencil_Plugin::show_hidden();
		$hidden_status = $hidden_on ? __( 'On', 'pencilino' ) : __( 'Off', 'pencilino' );

		// The parts of this tab, in menu order: label, icon, whether it is set up, and its status line.
		$sections = array(
			'access' => array( __( 'Access', 'pencilino' ), 'dashicons-lock', true, Pencil_Access::status() ),
			'notify' => array( __( 'Notifications', 'pencilino' ), 'dashicons-email-alt', (bool) Pencil_Notify::user_ids(), Pencil_Notify::status() ),
			'hidden' => array( __( 'Hidden status', 'pencilino' ), 'dashicons-visibility', $hidden_on, $hidden_status ),
		);
		?>
			<?php // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only success notices.
			if ( isset( $_GET['pencil-settings-saved'] ) ) : ?><div class="pencil-toast" role="status" data-pencil-toast><?php esc_html_e( 'Settings saved.', 'pencilino' ); ?></div><?php endif; ?>
		<div class="pencil-shell" data-subtabs>
			<nav class="pencil-side" aria-label="<?php esc_attr_e( 'Settings sections', 'pencilino' ); ?>">
				<button type="button" class="pencil-side__item pencil-subtabs__btn--active" data-subtab="overview" data-subtab-hash="settings-overview" aria-selected="true"><span><?php esc_html_e( 'Overview', 'pencilino' ); ?></span></button>
				<?php foreach ( $sections as $key => $part ) : ?>
					<button type="button" class="pencil-side__item" data-subtab="<?php echo esc_attr( $key ); ?>" data-subtab-hash="settings-<?php echo esc_attr( $key ); ?>" aria-selected="false"><span><?php echo esc_html( $part[0] ); ?></span><i class="pencil-side__dot<?php echo $part[2] ? ' show' : ''; ?>"></i></button>
				<?php endforeach; ?>
			</nav>

			<div class="pencil-main">
				<div data-subtab-panel="overview">
					<div class="pencil-content"><div class="pencil-card pencil-card--full">
						<?php Pencil_Admin_UI::intro( __( 'Features', 'pencilino' ), __( 'Overview', 'pencilino' ), false ); ?>
						<p class="pencil-overview__lead"><?php esc_html_e( 'Everything you can set up in Pencilino, and where each part stands.', 'pencilino' ); ?></p>
						<div class="pencil-overview__grid">
							<?php foreach ( $sections as $key => $part ) : ?>
							<a class="pencil-overview__tile" href="#settings-<?php echo esc_attr( $key ); ?>"><span class="pencil-overview__icon" aria-hidden="true"><span class="dashicons <?php echo esc_attr( $part[1] ); ?>"></span></span><span class="pencil-overview__body"><strong><?php echo esc_html( $part[0] ); ?></strong><span class="pencil-overview__status<?php echo $part[2] ? ' is-on' : ''; ?>"><?php echo esc_html( $part[3] ); ?></span></span><span class="pencil-overview__go dashicons dashicons-arrow-right-alt2" aria-hidden="true"></span></a>
						<?php endforeach; ?>
						</div>
					</div></div>
				</div>

				<div data-subtab-panel="access" hidden>
					<?php Pencil_Access::render_panel(); ?>
				</div>

				<div data-subtab-panel="notify" hidden>
					<?php Pencil_Notify::render_panel(); ?>
				</div>

				<div data-subtab-panel="hidden" hidden>
		<div class="pencil-content"><div class="pencil-card pencil-card--full">
			<?php Pencil_Admin_UI::intro( __( 'Hidden statuses', 'pencilino' ), __( 'Show hidden status', 'pencilino' ) ); ?>
			<?php Pencil_Admin_UI::save_form_open( 'view' ); ?>
				<div class="pencil-setting-row pencil-setting-row--first pencil-setting-row--text"><span><small><?php esc_html_e( 'By default, forms don\'t show the messages people see after they fill them out, like a thank-you or an error. Turn this on to see them too, and edit them with Pencilino.', 'pencilino' ); ?></small></span><?php Pencil_Admin_UI::toggle( 'show_hidden', __( 'Show hidden status', 'pencilino' ), Pencil_Plugin::show_hidden() ); ?></div>
				<div class="pencil-compare">
					<div class="pencil-compare__panel">
						<p class="pencil-compare__title"><?php esc_html_e( 'Off', 'pencilino' ); ?></p>
						<div class="pencil-shot pencil-shot--site pencil-shot--form" aria-hidden="true"><span class="pencil-shot__formtitle"><?php esc_html_e( 'Contact us', 'pencilino' ); ?></span><span class="pencil-shot__input"><?php esc_html_e( 'Your name', 'pencilino' ); ?></span><span class="pencil-shot__input"><?php esc_html_e( 'Your email', 'pencilino' ); ?></span><span class="pencil-shot__button"><?php esc_html_e( 'Send', 'pencilino' ); ?></span></div>
					</div>
					<span class="pencil-compare__arrow" aria-hidden="true"><span class="dashicons dashicons-arrow-right-alt"></span></span>
					<div class="pencil-compare__panel">
						<p class="pencil-compare__title"><?php esc_html_e( 'On', 'pencilino' ); ?></p>
						<div class="pencil-shot pencil-shot--site pencil-shot--form" aria-hidden="true"><span class="pencil-shot__formtitle"><?php esc_html_e( 'Contact us', 'pencilino' ); ?></span><span class="pencil-shot__input"><?php esc_html_e( 'Your name', 'pencilino' ); ?></span><span class="pencil-shot__input"><?php esc_html_e( 'Your email', 'pencilino' ); ?></span><span class="pencil-shot__button"><?php esc_html_e( 'Send', 'pencilino' ); ?></span><span class="pencil-shot__ok"><?php esc_html_e( 'Thanks, your message is sent', 'pencilino' ); ?></span></div>
					</div>
				</div>
				<?php Pencil_Admin_UI::save_form_close(); ?>
		</div></div>
				</div>
			</div>
		</div>
		<?php
	}
}
