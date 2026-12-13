/**
 * Features, Access and Notifications.
 * Access: the people who may use Pencilino, with four switches each. Notifications: who gets emails.
 * Every change saves right away. Search runs on the server, two letters or more, so the whole user list is never loaded.
 */
( function () {
	'use strict';

	var text = window.pencilAccess || {};
	var KEYS = [ 'edit', 'comment', 'focus', 'dev' ];
	var TRASH = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>';
	var LOCK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>';

	function el( tag, cls, label ) {
		var node = document.createElement( tag );
		if ( cls ) {
			node.className = cls;
		}
		if ( label !== undefined ) {
			node.textContent = label;
		}
		return node;
	}

	function initials( name ) {
		var parts = String( name || '' ).trim().split( /\s+/ );
		var first = parts[ 0 ] ? parts[ 0 ].charAt( 0 ) : '';
		var last = parts.length > 1 ? parts[ parts.length - 1 ].charAt( 0 ) : '';
		return ( first + last ).toUpperCase();
	}

	function toast( message ) {
		var node = el( 'div', 'pencil-toast', message );
		node.setAttribute( 'role', 'status' );
		document.body.appendChild( node );
		window.setTimeout( function () {
			node.remove();
		}, 3400 );
	}

	function post( root, data ) {
		var body = new FormData();
		body.append( 'nonce', root.getAttribute( 'data-nonce' ) );
		Object.keys( data ).forEach( function ( key ) {
			body.append( key, data[ key ] );
		} );
		return fetch( root.getAttribute( 'data-ajax' ), { method: 'POST', credentials: 'same-origin', body: body } )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( json && json.data && json.data.message ? json.data.message : ( text.error || 'Could not save. Please try again.' ) );
				}
				return json.data || {};
			} );
	}

	function person( user, extra ) {
		var wrap = el( 'span', 'pencil-focus__who' );
		wrap.appendChild( el( 'strong', '', user.name ) );
		wrap.appendChild( el( 'small', '', extra ) );
		return wrap;
	}

	/* The search box that adds a person. */
	function finder( root, action, onPick ) {
		var input = root.querySelector( '[data-finder-input]' );
		var list = root.querySelector( '[data-finder-results]' );
		var timer = null;
		var request = 0;

		function close() {
			list.hidden = true;
			input.setAttribute( 'aria-expanded', 'false' );
		}

		function options() {
			return Array.prototype.slice.call( list.querySelectorAll( 'li[role="option"]' ) );
		}

		function show( users ) {
			list.textContent = '';
			if ( ! users.length ) {
				list.appendChild( el( 'li', 'pencil-focus__note-row', text.noMatch || 'No users found' ) );
			}
			users.forEach( function ( user ) {
				var li = el( 'li' );
				li.setAttribute( 'role', 'option' );
				li.tabIndex = -1;
				li.appendChild( el( 'span', 'pencil-focus__avatar', initials( user.name ) ) );
				li.appendChild( person( user, ( user.role ? user.role + ' · ' : '' ) + user.email ) );
				li.addEventListener( 'mousedown', function ( event ) {
					event.preventDefault();
				} );
				li.addEventListener( 'click', function () {
					input.value = '';
					close();
					input.focus();
					onPick( user );
				} );
				li.addEventListener( 'keydown', function ( event ) {
					var all = options();
					var at = all.indexOf( li );
					if ( 'Enter' === event.key ) {
						event.preventDefault();
						li.click();
					} else if ( 'ArrowDown' === event.key && all[ at + 1 ] ) {
						event.preventDefault();
						all[ at + 1 ].focus();
					} else if ( 'ArrowUp' === event.key ) {
						event.preventDefault();
						( all[ at - 1 ] || input ).focus();
					} else if ( 'Escape' === event.key ) {
						close();
						input.focus();
					}
				} );
				list.appendChild( li );
			} );
			list.hidden = false;
			input.setAttribute( 'aria-expanded', 'true' );
		}

		input.addEventListener( 'input', function () {
			var term = input.value.trim();
			window.clearTimeout( timer );
			if ( term.length < 2 ) {
				close();
				return;
			}
			timer = window.setTimeout( function () {
				var mine = ++request;
				post( root, { action: action, q: term } ).then( function ( data ) {
					if ( mine === request ) {
						show( data.users || [] );
					}
				} ).catch( function () {} );
			}, 220 );
		} );

		input.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				close();
			} else if ( 'ArrowDown' === event.key && options()[ 0 ] ) {
				event.preventDefault();
				options()[ 0 ].focus();
			}
		} );

		document.addEventListener( 'click', function ( event ) {
			if ( ! root.querySelector( '.pencil-focus__finder' ).contains( event.target ) ) {
				close();
			}
		} );
	}

	/* Access: the table with a row per person. */
	function people( root ) {
		var rows = [];
		var body = root.querySelector( '[data-people-rows]' );
		var columns = text.columns || {};

		try {
			rows = JSON.parse( root.getAttribute( 'data-rows' ) || '[]' );
		} catch ( e ) {
			rows = [];
		}

		function noAccess( row ) {
			return ! row.edit && ! row.comment;
		}

		function change( row, key, value ) {
			var before = row[ key ];
			row[ key ] = value;
			render( row.id, key );
			post( root, { action: 'pencil_people_save', 'do': 'set', user: row.id, key: key, value: value ? 1 : 0 } )
				.then( function () {
					toast( text.saved || 'Saved' );
				} )
				.catch( function ( error ) {
					row[ key ] = before;
					render( row.id, key );
					toast( error.message );
				} );
		}

		function remove( row ) {
			var before = rows.slice();
			rows = rows.filter( function ( item ) {
				return item.id !== row.id;
			} );
			render();
			post( root, { action: 'pencil_people_save', 'do': 'remove', user: row.id } )
				.then( function () {
					toast( text.removed || 'Removed' );
				} )
				.catch( function ( error ) {
					rows = before;
					render();
					toast( error.message );
				} );
		}

		function toggle( row, key ) {
			var wrap = el( 'span', 'pencil-setting-switch pencil-setting-switch--small' );
			var input = el( 'input' );
			var locked = row.admin && ( 'edit' === key || 'comment' === key );
			input.type = 'checkbox';
			input.setAttribute( 'role', 'switch' );
			input.setAttribute( 'data-user', row.id );
			input.setAttribute( 'data-key', key );
			input.setAttribute( 'aria-label', ( columns[ key ] || key ) + ': ' + row.name );
			input.checked = locked || !! row[ key ];
			// Focus mode and Dev mode only work for someone with access.
			input.disabled = locked || ( ( 'focus' === key || 'dev' === key ) && noAccess( row ) );
			if ( input.disabled && ! locked ) {
				input.checked = false;
			}
			input.addEventListener( 'change', function () {
				change( row, key, input.checked );
			} );
			wrap.appendChild( input );
			wrap.appendChild( el( 'span', 'pencil-setting-switch__track' ) ).setAttribute( 'aria-hidden', 'true' );
			return wrap;
		}

		function render( focusUser, focusKey ) {
			body.textContent = '';
			rows.forEach( function ( row ) {
				var tr = el( 'tr' );
				var first = el( 'td' );
				var who = el( 'div', 'pencil-people__person' );
				var info = person( row, row.role );
				if ( noAccess( row ) ) {
					info.appendChild( el( 'small', 'pencil-people__noaccess', text.noAccess || 'No access' ) );
				}
				who.appendChild( el( 'span', 'pencil-focus__avatar', initials( row.name ) ) );
				who.appendChild( info );
				first.appendChild( who );
				tr.appendChild( first );

				KEYS.forEach( function ( key ) {
					var cell = el( 'td' );
					cell.appendChild( toggle( row, key ) );
					tr.appendChild( cell );
				} );

				var end = el( 'td' );
				if ( row.admin ) {
					var lock = el( 'span', 'pencil-people__lock' );
					lock.innerHTML = LOCK;
					lock.title = text.adminLock || 'Administrators always have access';
					lock.setAttribute( 'aria-label', lock.title );
					lock.setAttribute( 'role', 'img' );
					end.appendChild( lock );
				} else {
					var del = el( 'button', 'pencil-icon-button' );
					del.type = 'button';
					del.innerHTML = TRASH;
					del.setAttribute( 'aria-label', ( text.remove || 'Remove' ) + ' ' + row.name );
					del.addEventListener( 'click', function () {
						remove( row );
					} );
					end.appendChild( del );
				}
				tr.appendChild( end );
				body.appendChild( tr );
			} );

			if ( focusUser ) {
				var again = body.querySelector( 'input[data-user="' + focusUser + '"][data-key="' + focusKey + '"]' );
				if ( again ) {
					again.focus();
				}
			}
		}

		finder( root, 'pencil_people_search', function ( user ) {
			if ( rows.some( function ( row ) {
				return row.id === user.id;
			} ) ) {
				return;
			}
			post( root, { action: 'pencil_people_save', 'do': 'add', user: user.id } )
				.then( function ( data ) {
					if ( data.row ) {
						rows.push( data.row );
						render();
					}
					toast( text.added || 'Added' );
				} )
				.catch( function ( error ) {
					toast( error.message );
				} );
		} );

		render();
	}

	/* Notifications: who gets an email, bundling and a test email. */
	function notify( root ) {
		var users = [];
		var list = root.querySelector( '[data-notify-list]' );
		var empty = root.querySelector( '[data-notify-empty]' );
		var bundle = root.querySelector( '[data-notify-bundle]' );
		var test = root.querySelector( '[data-notify-test]' );

		try {
			users = JSON.parse( root.getAttribute( 'data-users' ) || '[]' );
		} catch ( e ) {
			users = [];
		}

		function render() {
			list.textContent = '';
			users.forEach( function ( user ) {
				var li = el( 'li' );
				var del = el( 'button', 'pencil-icon-button' );
				li.appendChild( el( 'span', 'pencil-focus__avatar', initials( user.name ) ) );
				li.appendChild( person( user, user.email ) );
				del.type = 'button';
				del.innerHTML = TRASH;
				del.setAttribute( 'aria-label', ( text.remove || 'Remove' ) + ' ' + user.name );
				del.addEventListener( 'click', function () {
					var before = users.slice();
					users = users.filter( function ( item ) {
						return item.id !== user.id;
					} );
					render();
					post( root, { action: 'pencil_notify_save', 'do': 'remove', user: user.id } )
						.then( function () {
							toast( text.removed || 'Removed' );
						} )
						.catch( function ( error ) {
							users = before;
							render();
							toast( error.message );
						} );
				} );
				li.appendChild( del );
				list.appendChild( li );
			} );
			list.hidden = ! users.length;
			empty.hidden = users.length > 0;
		}

		finder( root, 'pencil_notify_search', function ( user ) {
			if ( users.some( function ( item ) {
				return item.id === user.id;
			} ) ) {
				return;
			}
			post( root, { action: 'pencil_notify_save', 'do': 'add', user: user.id } )
				.then( function () {
					users.push( user );
					render();
					toast( text.added || 'Added' );
				} )
				.catch( function ( error ) {
					toast( error.message );
				} );
		} );

		if ( bundle ) {
			bundle.addEventListener( 'change', function () {
				var on = bundle.checked;
				post( root, { action: 'pencil_notify_save', 'do': 'bundle', value: on ? 1 : 0 } )
					.then( function () {
						toast( text.saved || 'Saved' );
					} )
					.catch( function ( error ) {
						bundle.checked = ! on;
						toast( error.message );
					} );
			} );
		}

		if ( test ) {
			test.addEventListener( 'click', function () {
				test.disabled = true;
				post( root, { action: 'pencil_notify_test' } )
					.then( function ( data ) {
						toast( data.message || text.sent || 'Test email sent' );
					} )
					.catch( function ( error ) {
						toast( error.message );
					} )
					.then( function () {
						test.disabled = false;
					} );
			} );
		}

		render();
	}

	document.querySelectorAll( '[data-pencil-people]' ).forEach( people );
	document.querySelectorAll( '[data-pencil-notify]' ).forEach( notify );
}() );