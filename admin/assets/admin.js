/* global jQuery, scraperblockAdmin */
(function ($) {
	'use strict';

	var cfg = window.scraperblockAdmin || {};
	var i18n = cfg.i18n || {};
	var $tabs = $('.gg-tab-btn');
	var $breadcrumbCurrent = $('#gg-breadcrumb-current');
	var $footerBar = $('#gg-footer-bar');
	var $form = $('#gg-settings-form');
	var $saveBtn = $('#gg-save-btn');
	var $resetBtn = $('#gg-reset-btn');
	var $toast = $('#gg-toast');
	var toastTimer = null;

	function updateTabUi(target, label) {
		if ($breadcrumbCurrent.length) {
			$breadcrumbCurrent.text(label || '');
		}
		if ($footerBar.length) {
			var visible = ($footerBar.data('tab-visible') || '').toString().split(',');
			$footerBar.toggle(visible.indexOf(target) !== -1);
		}
	}

	function setBusy(isBusy) {
		$saveBtn.prop('disabled', isBusy);
		$resetBtn.prop('disabled', isBusy);
	}

	// Save message card: title, optional second line, close button and time bar. Errors stay until closed.
	function toastCard( el, prefix, message, type, asHtml ) {
		if ( ! el ) { return; }
		clearTimeout( el.toastCardTimer );
		var state = 'saving' === type ? 'info' : ( 'error' === type || 'reset' === type ? type : 'success' );
		var base  = prefix + '-toast';
		el.textContent = '';
		el.className   = base;
		if ( ! message ) { return; }

		var add = function ( parent, tag, name, text ) {
			var node = document.createElement( tag );
			node.className = base + '-' + name;
			if ( text ) { node[ asHtml ? 'innerHTML' : 'textContent' ] = text; }
			parent.appendChild( node );
			return node;
		};
		var title = String( message );
		var note  = '';
		var two   = title.match( /^([^<]+?[.!?])\s+([^<]+)$/ );
		if ( two ) {
			title = two[ 1 ].replace( /\.$/, '' );
			note  = two[ 2 ];
		}

		add( el, 'span', 'icon' ).setAttribute( 'aria-hidden', 'true' );
		var body = add( el, 'span', 'body' );
		add( body, 'span', 'title', title );
		if ( note ) { add( body, 'span', 'note', note ); }

		var hide = function () {
			clearTimeout( el.toastCardTimer );
			el.classList.remove( base + '-show' );
		};
		if ( 'info' !== state ) {
			var close = add( el, 'button', 'close' );
			close.type = 'button';
			close.setAttribute( 'aria-label', el.getAttribute( 'data-close' ) || 'Close' );
			close.addEventListener( 'click', hide );
		}
		if ( 'success' === state || 'reset' === state ) {
			add( el, 'span', 'bar' );
			el.toastCardTimer = setTimeout( hide, 3000 );
		}

		el.className = base + ' ' + base + '-' + state;
		void el.offsetHeight;
		el.classList.add( base + '-show' );
	}

	function showToast(message, type) {
		toastCard( $toast[ 0 ], 'gg', message, type, false );
	}

	function applySettingsToForm(settings) {
		if (!settings || typeof settings !== 'object') {
			return;
		}
		Object.keys(settings).forEach(function (key) {
			if (Array.isArray(settings[key])) {
				$('[name="scraperblock_settings[' + key + '][]"]').each(function () {
					$(this).prop('checked', settings[key].indexOf($(this).val()) !== -1);
				});
				return;
			}
			var selector = '[name="scraperblock_settings[' + key + ']"]';
			var $field = $(selector);
			if (!$field.length) {
				return;
			}
			if ($field.is(':checkbox')) {
				$field.prop('checked', String(settings[key]) === 'yes');
			} else {
				$field.val(settings[key]);
			}
			$field.trigger('change');
		});
	}

	function initBotListShowcase() {
		var $searchInputs = $('.gg-botlist-search');
		if ($searchInputs.length) {
			$searchInputs.on('input', function () {
				var query = ($(this).val() || '').toString().trim().toLowerCase();
				var $chips = $(this).closest('.gg-botlist-card').find('.gg-bot-chip');
				$chips.each(function () {
					var haystack = ($(this).data('bot-signature') || '').toString();
					$(this).toggle(query === '' || haystack.indexOf(query) !== -1);
				});
			});
		}
	}

	if ($tabs.length) {
		$tabs.on('click', function () {
			var $btn = $(this);
			var target = ($btn.data('tab') || '').toString();
			var label = ($btn.data('breadcrumb') || $btn.text() || '').toString().trim();

			$tabs.removeClass('gg-tab-active').attr('aria-selected', 'false');
			$btn.addClass('gg-tab-active').attr('aria-selected', 'true');
			$('.gg-tab-panel').removeClass('gg-tab-panel-active');
			$('[data-panel="' + target + '"]').addClass('gg-tab-panel-active');
			updateTabUi(target, label);
		});

		var $active = $('.gg-tab-btn.gg-tab-active').first();
		if ($active.length) {
			updateTabUi(($active.data('tab') || '').toString(), ($active.data('breadcrumb') || $active.text() || '').toString().trim());
		}
	}

	initBotListShowcase();

	if (!$form.length || !cfg.ajaxUrl || !cfg.saveAction || !cfg.saveNonce) {
		return;
	}

	$('#gg-add-my-ip').on('click', function () {
		var $box = $('#gg-allowed-ips');
		var ip = (cfg.myIp || '').toString();
		if (!ip) {
			showToast(i18n.ip_unknown || 'Could not detect your IP address.', 'error');
			return;
		}
		var lines = ($box.val() || '').toString().split(/[\s,]+/).filter(Boolean);
		if (lines.indexOf(ip) !== -1) {
			showToast(i18n.ip_exists || 'Your IP is already on the list.', 'error');
			return;
		}
		if (lines.length >= (cfg.maxAllowedIps || 10)) {
			showToast(i18n.ip_limit || 'The safe list is full.', 'error');
			return;
		}
		lines.push(ip);
		$box.val(lines.join('\n'));
		showToast(i18n.ip_added || 'Your IP was added. Save settings to apply.', 'success');
	});

	$saveBtn.on('click', function () {
		$form.trigger('submit');
	});

	$form.on('submit', function (event) {
		event.preventDefault();
		setBusy(true);

		var formData = $form.serializeArray();
		formData.push({ name: 'action', value: cfg.saveAction });
		formData.push({ name: 'nonce', value: cfg.saveNonce });

		$.post(cfg.ajaxUrl, $.param(formData))
			.done(function (response) {
				if (response && response.success) {
					showToast((response.data && response.data.message) || i18n.saved || 'Settings saved. Your changes are live.', 'success');
				} else {
					showToast((response && response.data && response.data.message) || i18n.save_error || 'Could not save. Please try again.', 'error');
				}
			})
			.fail(function () {
				showToast(i18n.save_error || 'Could not save. Please try again.', 'error');
			})
			.always(function () {
				setBusy(false);
			});
	});

	$resetBtn.on('click', function () {
		if (!cfg.resetAction || !cfg.resetNonce) {
			return;
		}
		if (!window.confirm(i18n.reset_confirm || 'Reset all settings to default values?')) {
			return;
		}
		setBusy(true);
		$.post(cfg.ajaxUrl, {
			action: cfg.resetAction,
			nonce: cfg.resetNonce
		}).done(function (response) {
			if (response && response.success) {
				applySettingsToForm(response.data && response.data.settings ? response.data.settings : {});
				showToast((response.data && response.data.message) || i18n.reset_done || 'Settings reset. Default values are back.', 'reset');
				return;
			}
			showToast((response && response.data && response.data.message) || i18n.reset_error || 'Could not reset. Please try again.', 'error');
		}).fail(function () {
			showToast(i18n.reset_error || 'Could not reset. Please try again.', 'error');
		}).always(function () {
			setBusy(false);
		});
	});

	// ── Review notice dismiss ─────────────────────────────────────────────
	if ( typeof scraperblock_notices !== 'undefined' && scraperblock_notices.nonce ) {
		$( document ).on( 'click', '[data-gg-review-action]', function () {
			var action  = $( this ).data( 'gg-review-action' );
			var $notice = $( '#gg-review-notice' );
			$.post( scraperblock_notices.ajaxUrl, {
				action:         'scraperblock_dismiss_review',
				nonce:          scraperblock_notices.nonce,
				dismiss_action: action,
			} ).always( function () {
				$notice.slideUp( 200 );
			} );
		} );

		// WP's native X button — treat as "Maybe Later" (14-day hide).
		$( '#gg-review-notice' ).on( 'click', '.notice-dismiss', function () {
			$.post( scraperblock_notices.ajaxUrl, {
				action:         'scraperblock_dismiss_review',
				nonce:          scraperblock_notices.nonce,
				dismiss_action: 'later',
			} );
		} );
	}

	// ── Help dropdown ─────────────────────────────────────────────────────────
	var $helpBtn      = $( '#gg-help-btn' );
	var $helpDropdown = $( '#gg-help-dropdown' );

	$helpBtn.on( 'click', function ( e ) {
		e.stopPropagation();
		var opening = $helpDropdown.attr( 'hidden' ) !== undefined;
		if ( opening ) {
			$helpDropdown.removeAttr( 'hidden' );
			$helpBtn.addClass( 'is-open' ).attr( 'aria-expanded', 'true' );
		} else {
			$helpDropdown.attr( 'hidden', '' );
			$helpBtn.removeClass( 'is-open' ).attr( 'aria-expanded', 'false' );
		}
	} );

	$( document ).on( 'click', function () {
		$helpDropdown.attr( 'hidden', '' );
		$helpBtn.removeClass( 'is-open' ).attr( 'aria-expanded', 'false' );
	} );

	$helpDropdown.on( 'click', function ( e ) {
		e.stopPropagation();
	} );

	// Escape closes the menu and hands focus back to the Help button.
	$( document ).on( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && $helpDropdown.attr( 'hidden' ) === undefined ) {
			$helpDropdown.attr( 'hidden', '' );
			$helpBtn.removeClass( 'is-open' ).attr( 'aria-expanded', 'false' ).trigger( 'focus' );
		}
	} );
})(jQuery);

/* Save button in the header of every settings card. It stands in for the tab's own Save button:
 * a click is passed on to it, so saving works as before and still saves the whole tab. */
( function () {
	'use strict';

	function init() {
		var save = document.querySelector( '#gg-save-btn' );
		var form = save && save.closest( 'form' );
		if ( ! form ) {
			return;
		}
		var bar = save.closest( '[data-tab-visible]' );
		var tabs = bar ? bar.getAttribute( 'data-tab-visible' ).split( ',' ) : [];
		var wanted = '[name^="scraperblock"]';
		var covered = {};
		var buttons = [];
		var active = null;

		Array.prototype.forEach.call( form.querySelectorAll( '.gg-card' ), function ( card ) {
			var panel = card.closest( '[data-panel]' );
			var tab = panel ? panel.getAttribute( 'data-panel' ) : '';
			var head = card.querySelector( '.gg-card-header' );
			if ( ( bar && tabs.indexOf( tab ) === -1 ) || ! head || ! card.querySelector( wanted ) ) {
				return;
			}
			var actions = head.querySelector( '.gg-card-header-actions' );
			if ( ! actions ) {
				actions = document.createElement( 'div' );
				actions.className = 'gg-card-header-actions';
				head.appendChild( actions );
			}
			var button = document.createElement( 'button' );
			button.type = 'button';
			button.className = 'wc-head-save';
			button.textContent = save.textContent.trim();
			button.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				event.stopPropagation();
				if ( save.disabled ) {
					return;
				}
				active = button;
				save.click();
			} );
			actions.insertBefore( button, actions.firstChild );
			buttons.push( button );
			covered[ tab ] = true;
		} );

		// The bottom button is hidden only when every tab it serves now has one in a header.
		var missed = tabs.some( function ( tab ) {
			return form.querySelector( '[data-panel="' + tab + '"]' ) && ! covered[ tab ];
		} );
		if ( ! buttons.length || missed ) {
			return;
		}
		save.style.setProperty( 'display', 'none', 'important' );

		new MutationObserver( function () {
			// Only the clicked button shows the saving state.
			if ( active ) {
				active.disabled = save.disabled;
				active.textContent = save.textContent.trim();
			}
		} ).observe( save, { attributes: true, childList: true, characterData: true, subtree: true } );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );

/* Links elsewhere on the page that open a tab (the Help menu's "Upgrade to Pro"). */
jQuery( function ( $ ) {
	$( '.gg-help-item[data-goto-tab]' ).off( 'click.scraperblock' ).on( 'click.scraperblock', function ( event ) {
		event.preventDefault();
		$( '.gg-tab-btn[data-tab="' + $( this ).data( 'goto-tab' ) + '"]' ).trigger( 'click' ).trigger( 'focus' );
		$( '#gg-help-dropdown' ).attr( 'hidden', '' );
		$( '#gg-help-btn' ).removeClass( 'is-open' ).attr( 'aria-expanded', 'false' );
	} );
} );

/* Copy button for the first-order offer code on the PRO tab. */
( function () {
	document.addEventListener( 'click', function ( event ) {
		var button = event.target.closest ? event.target.closest( '[data-gg-offer-copy]' ) : null;
		if ( ! button ) {
			return;
		}
		var field = document.querySelector( button.getAttribute( 'data-gg-offer-copy' ) );
		if ( ! field ) {
			return;
		}
		var original = button.textContent;
		function done() {
			button.textContent = button.getAttribute( 'data-gg-offer-copied' ) || 'Copied';
			window.setTimeout( function () {
				button.textContent = original;
			}, 1600 );
		}
		function fallback() {
			field.select();
			try {
				document.execCommand( 'copy' );
				done();
			} catch ( err ) {
				/* The code is selected, so the user can copy it by hand. */
			}
		}
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( field.value ).then( done, fallback );
		} else {
			fallback();
		}
	} );
}() );
