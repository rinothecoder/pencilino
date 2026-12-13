<?php
/**
 * Access: who may use Pencilino, and what each person may do.
 *
 * Administrators are always on the list and may always edit and comment. Everyone else is added
 * by name, with four switches: Edit content, Comment, Focus mode and Dev mode. Nobody else sees Pencilino.
 *
 * Up to 2.3 access was set per role, and Focus mode and Dev mode had their own user lists. The first
 * time this version runs, migrate() turns those into the new list, so nobody loses access.
 *
 * @package Pencilino
 */

defined( 'ABSPATH' ) || exit;

final class Pencil_Access {

	const OPTION       = 'pencil_people';
	const LEGACY_ROLES = 'pencil_access_roles';
	const KEYS         = array( 'edit', 'comment', 'focus', 'dev' );
	const MAX_RESULTS  = 8;

	public static function init() {
		// After Pencil_Client::migrate_clients_role() (priority 2), so people from the old Clients role move along.
		add_action( 'init', array( __CLASS__, 'migrate' ), 3 );
		add_action( 'wp_ajax_pencil_people_search', array( __CLASS__, 'ajax_search' ) );
		add_action( 'wp_ajax_pencil_people_save', array( __CLASS__, 'ajax_save' ) );
		add_action( 'delete_user', array( __CLASS__, 'forget_user' ) );
	}

	/** A row with every switch off. */
	private static function blank() {
		return array_fill_keys( self::KEYS, false );
	}

	/** The saved list: user ID => the four switches. */
	public static function people() {
		$out = array();
		foreach ( (array) get_option( self::OPTION, array() ) as $id => $row ) {
			$id = absint( $id );
			if ( ! $id || ! is_array( $row ) ) {
				continue;
			}
			$clean = self::blank();
			foreach ( self::KEYS as $key ) {
				$clean[ $key ] = ! empty( $row[ $key ] );
			}
			$out[ $id ] = $clean;
		}
		return $out;
	}

	private static function save_people( $people ) {
		update_option( self::OPTION, $people, true );
	}

	/** Whether this user is an administrator. They always have access, so nobody locks themselves out. */
	public static function is_admin_user( $user ) {
		return $user instanceof WP_User && $user->exists() && ( in_array( 'administrator', (array) $user->roles, true ) || is_super_admin( $user->ID ) );
	}

	/** The four switches of one user, the current user by default. */
	public static function settings( $user = null ) {
		$user = $user instanceof WP_User ? $user : wp_get_current_user();
		if ( ! $user instanceof WP_User || ! $user->exists() ) {
			return self::blank();
		}
		$people = self::people();
		$row    = isset( $people[ $user->ID ] ) ? $people[ $user->ID ] : self::blank();
		if ( self::is_admin_user( $user ) ) {
			$row['edit']    = true;
			$row['comment'] = true;
		}
		return $row;
	}

	/** Whether a user may do one thing: edit, comment, focus or dev. */
	public static function can( $what, $user = null ) {
		$row = self::settings( $user );
		return ! empty( $row[ $what ] );
	}

	/** Whether this user sees Pencilino at all: they may edit, comment, or both. */
	public static function allows( $user ) {
		$row = self::settings( $user );
		return $row['edit'] || $row['comment'];
	}

	/**
	 * Add users to the list with the given switches on. Used by older migrations.
	 *
	 * @param int[]               $ids  User IDs.
	 * @param array<string,bool>  $on   Switches to turn on.
	 * @return void
	 */
	public static function add_people( $ids, $on ) {
		self::migrate();
		$people = self::people();
		foreach ( array_map( 'absint', (array) $ids ) as $id ) {
			if ( ! $id ) {
				continue;
			}
			$row = isset( $people[ $id ] ) ? $people[ $id ] : self::blank();
			foreach ( self::KEYS as $key ) {
				if ( ! empty( $on[ $key ] ) ) {
					$row[ $key ] = true;
				}
			}
			$people[ $id ] = $row;
		}
		self::save_people( $people );
	}

	/**
	 * One-time move from the settings of 2.3 and older. Runs once: as soon as the list is saved, it costs nothing.
	 *
	 * - Everyone whose role had access (Editors when no roles were chosen) gets Edit content and Comment.
	 * - Focus mode users keep Focus mode. Dev mode users keep Dev mode.
	 * The old settings stay in the database, so going back to an older version still works.
	 *
	 * @return void
	 */
	public static function migrate() {
		if ( false !== get_option( self::OPTION, false ) ) {
			return;
		}

		$people = array();
		$roles  = get_option( self::LEGACY_ROLES, null );
		$roles  = is_array( $roles ) ? array_values( array_filter( array_map( 'sanitize_key', $roles ) ) ) : array( 'editor' );
		$roles  = array_values( array_diff( $roles, array( 'administrator' ) ) );

		if ( $roles ) {
			$ids = get_users(
				array(
					'role__in'     => $roles,
					'role__not_in' => array( 'administrator' ),
					'fields'       => 'ID',
					'number'       => 2000,
				)
			);
			foreach ( $ids as $id ) {
				$people[ (int) $id ] = array_merge( self::blank(), array( 'edit' => true, 'comment' => true ) );
			}
		}

		foreach ( array_map( 'absint', (array) get_option( 'pencil_focus_users', array() ) ) as $id ) {
			$user = $id ? get_userdata( $id ) : false;
			if ( ! $user || self::is_admin_user( $user ) ) {
				continue;
			}
			$row          = isset( $people[ $id ] ) ? $people[ $id ] : self::blank();
			$row['focus'] = true;
			$people[ $id ] = $row;
		}

		foreach ( array_map( 'absint', (array) get_option( 'pencil_dev_users', array() ) ) as $id ) {
			if ( ! $id || ! get_userdata( $id ) ) {
				continue;
			}
			$row         = isset( $people[ $id ] ) ? $people[ $id ] : self::blank();
			$row['dev']  = true;
			$people[ $id ] = $row;
		}

		self::save_people( $people );
	}

	/** One user as the Access table shows it. */
	public static function row( $user ) {
		$names = wp_roles()->get_names();
		$role  = ! empty( $user->roles ) ? reset( $user->roles ) : '';
		return array_merge(
			array(
				'id'    => (int) $user->ID,
				'name'  => $user->display_name ? $user->display_name : $user->user_login,
				'email' => $user->user_email,
				'role'  => isset( $names[ $role ] ) ? translate_user_role( $names[ $role ] ) : '',
				'admin' => self::is_admin_user( $user ),
			),
			self::settings( $user )
		);
	}

	/** Everyone in the table: administrators first, then the people on the list. Only these users are loaded. */
	public static function rows() {
		$rows = array();
		$seen = array();
		foreach ( get_users( array( 'role' => 'administrator', 'orderby' => 'display_name', 'number' => 100 ) ) as $user ) {
			$rows[]               = self::row( $user );
			$seen[ $user->ID ] = true;
		}
		$ids = array_values( array_diff( array_keys( self::people() ), array_keys( $seen ) ) );
		if ( $ids ) {
			foreach ( get_users( array( 'include' => $ids, 'orderby' => 'display_name', 'number' => count( $ids ) ) ) as $user ) {
				$rows[] = self::row( $user );
			}
		}
		return $rows;
	}

	/** A short status line for the Features overview. */
	public static function status() {
		$count = count( self::rows() );
		/* translators: %d: number of people who may use Pencilino */
		return sprintf( _n( '%d person', '%d people', $count, 'pencilino' ), $count );
	}

	/** Every handler checks the nonce itself first. */
	private static function ajax_guard() {
		if ( ! Pencil_Client::can_manage() ) {
			wp_send_json_error( array( 'message' => __( 'You cannot change these settings.', 'pencilino' ) ), 403 );
		}
	}

	/** Search by name or email. Two letters or more, a handful of results, never administrators or people already on the list. */
	public static function ajax_search() {
		check_ajax_referer( 'pencil_people', 'nonce' );
		self::ajax_guard();
		$term = isset( $_POST['q'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['q'] ) ) ) : '';
		if ( strlen( $term ) < 2 ) {
			wp_send_json_success( array( 'users' => array() ) );
		}
		$query = new WP_User_Query(
			array(
				'search'         => '*' . $term . '*',
				'search_columns' => array( 'user_login', 'user_email', 'display_name', 'user_nicename' ),
				'role__not_in'   => array( 'administrator' ),
				'exclude'        => array_keys( self::people() ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- User query with a short list of IDs.
				'orderby'        => 'display_name',
				'number'         => self::MAX_RESULTS,
			)
		);
		wp_send_json_success( array( 'users' => array_map( array( __CLASS__, 'row' ), $query->get_results() ) ) );
	}

	/** Add a person, remove one, or flip one of their switches. */
	public static function ajax_save() {
		check_ajax_referer( 'pencil_people', 'nonce' );
		self::ajax_guard();
		$id   = isset( $_POST['user'] ) ? absint( $_POST['user'] ) : 0;
		$do   = isset( $_POST['do'] ) ? sanitize_key( wp_unslash( $_POST['do'] ) ) : '';
		$user = $id ? get_userdata( $id ) : false;
		if ( ! $user ) {
			wp_send_json_error( array( 'message' => __( 'This user does not exist.', 'pencilino' ) ), 400 );
		}
		$people = self::people();
		$admin  = self::is_admin_user( $user );

		if ( 'add' === $do ) {
			if ( $admin ) {
				wp_send_json_error( array( 'message' => __( 'Administrators are always on the list.', 'pencilino' ) ), 400 );
			}
			// Clients usually want a calm WordPress, so Focus mode starts on.
			$people[ $id ] = array( 'edit' => true, 'comment' => true, 'focus' => true, 'dev' => false );
		} elseif ( 'remove' === $do ) {
			if ( $admin ) {
				wp_send_json_error( array( 'message' => __( 'Administrators always have access.', 'pencilino' ) ), 400 );
			}
			unset( $people[ $id ] );
		} elseif ( 'set' === $do ) {
			$key = isset( $_POST['key'] ) ? sanitize_key( wp_unslash( $_POST['key'] ) ) : '';
			if ( ! in_array( $key, self::KEYS, true ) || ( $admin && in_array( $key, array( 'edit', 'comment' ), true ) ) ) {
				wp_send_json_error( array( 'message' => __( 'This cannot be changed.', 'pencilino' ) ), 400 );
			}
			$row           = isset( $people[ $id ] ) ? $people[ $id ] : self::blank();
			$row[ $key ]   = ! empty( $_POST['value'] );
			$people[ $id ] = $row;
		} else {
			wp_send_json_error( array( 'message' => __( 'Nothing to do.', 'pencilino' ) ), 400 );
		}

		self::save_people( $people );
		wp_send_json_success( array( 'row' => 'remove' === $do ? null : self::row( $user ) ) );
	}

	/** A deleted user drops out of the list. */
	public static function forget_user( $id ) {
		$people = self::people();
		if ( isset( $people[ (int) $id ] ) ) {
			unset( $people[ (int) $id ] );
			self::save_people( $people );
		}
	}

	/** A small info icon with a tooltip. */
	public static function info( $tip ) {
		return '<button type="button" class="pencil-info" data-tip="' . esc_attr( $tip ) . '" aria-label="' . esc_attr( $tip ) . '"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8v.5"/></svg></button>';
	}

	/** The panel in Features. access.js fills the table. */
	public static function render_panel() {
		$allowed = array(
			'button' => array( 'type' => array(), 'class' => array(), 'data-tip' => array(), 'aria-label' => array() ),
			'svg'    => array( 'viewbox' => array(), 'fill' => array(), 'stroke' => array(), 'stroke-width' => array(), 'stroke-linecap' => array(), 'aria-hidden' => array() ),
			'circle' => array( 'cx' => array(), 'cy' => array(), 'r' => array() ),
			'path'   => array( 'd' => array() ),
		);
		?>
		<div class="pencil-content"><div class="pencil-card pencil-card--full pencil-access">
			<?php Pencil_Admin_UI::intro( __( 'Who can use Pencilino', 'pencilino' ), __( 'Access', 'pencilino' ) ); ?>
			<p class="pencil-focus__lead"><?php esc_html_e( 'Administrators are always here. Add anyone else who works on the website and switch on what each of them may do. Nobody else sees Pencilino.', 'pencilino' ); ?></p>
			<div data-pencil-people data-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'pencil_people' ) ); ?>" data-rows="<?php echo esc_attr( wp_json_encode( self::rows() ) ); ?>">
				<div class="pencil-focus__finder">
					<input type="text" data-finder-input role="combobox" aria-expanded="false" aria-autocomplete="list" autocomplete="off" placeholder="<?php esc_attr_e( 'Add a person: search by name or email', 'pencilino' ); ?>" aria-label="<?php esc_attr_e( 'Add a person', 'pencilino' ); ?>">
					<ul class="pencil-focus__results" data-finder-results role="listbox" hidden></ul>
				</div>
				<table class="pencil-people">
					<colgroup><col><col class="pencil-people__toggle"><col class="pencil-people__toggle"><col class="pencil-people__toggle"><col class="pencil-people__toggle"><col class="pencil-people__end"></colgroup>
					<thead><tr>
						<th scope="col"><?php esc_html_e( 'Person', 'pencilino' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Edit content', 'pencilino' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Comment', 'pencilino' ); ?></th>
						<th scope="col"><?php esc_html_e( 'Focus mode', 'pencilino' ); ?><?php echo wp_kses( self::info( __( 'When this person logs in, they go straight to the website instead of the WordPress dashboard, and they see a cleaner top bar.', 'pencilino' ) ), $allowed ); ?></th>
						<th scope="col"><?php esc_html_e( 'Dev mode', 'pencilino' ); ?><?php echo wp_kses( self::info( __( 'Adds a Dev button next to Edit on the website, to inspect elements and adjust spacing and framework classes.', 'pencilino' ) ), $allowed ); ?></th>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'pencilino' ); ?></span></th>
					</tr></thead>
					<tbody data-people-rows></tbody>
				</table>
			</div>
		</div></div>
		<?php
	}
}