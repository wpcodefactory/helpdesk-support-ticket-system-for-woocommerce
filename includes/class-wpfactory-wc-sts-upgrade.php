<?php
/**
 * Helpdesk Support Ticket System for WooCommerce - "Pro features" page (free edition only).
 *
 * A header tab that describes what the Pro plugin adds, with a link to it, and a Companies tab that shows the Pro
 * screen empty and locked. Information only: no Pro code, and every feature of this plugin works without Pro.
 *
 * @version 3.1.0
 * @since   3.1.0
 *
 * @author  WPFactory
 *
 * @package WPFactory\WC_Support_Ticket_System
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WPFactory_WC_STS_Upgrade' ) ) :

	/**
	 * WPFactory_WC_STS_Upgrade class.
	 */
	class WPFactory_WC_STS_Upgrade {

		/**
		 * Pro plugin page.
		 */
		const URL = 'https://wpfactory.com/item/helpdesk-support-ticketing-system-for-woocommerce/';

		/**
		 * Loaded instance.
		 *
		 * @var WPFactory_WC_STS_Upgrade|null
		 */
		protected static $instance = null;

		/**
		 * Returns the loaded instance.
		 *
		 * @return WPFactory_WC_STS_Upgrade
		 */
		public static function get_instance() {
			if ( null === self::$instance ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		/**
		 * Constructor.
		 */
		public function __construct() {
			add_filter( 'wpfactory_wc_sts_header_tabs', array( $this, 'header_tab' ), 50 );
			add_action( 'wpfactory_wc_sts_render_tab_pro', array( $this, 'render' ) );
			add_filter( 'wpfactory_wc_sts_header_tabs', array( $this, 'companies_tab' ), 15 );
			add_action( 'wpfactory_wc_sts_render_tab_companies', array( $this, 'render_companies' ) );
			add_filter( 'wpfactory_wc_sts_settings_sections', array( $this, 'preview_sections' ), 99 );
		}

		/**
		 * Whether Helpdesk Pro is active (the free plugin stands down then, so this is a second guard).
		 *
		 * @version 3.1.1
		 * @since   3.1.1
		 *
		 * @return bool
		 */
		public static function is_pro() {
			return function_exists( 'wpfactory_wc_sts_is_pro_active' ) && wpfactory_wc_sts_is_pro_active();
		}

		/**
		 * Pro settings shown locked in Settings and Automation: each section draws its own cards and has no fields, so
		 * nothing is posted or saved. A section that already exists (Pro or an add-on) is never replaced.
		 *
		 * @version 3.1.1
		 * @since   3.1.1
		 *
		 * @param array $sections Settings sections: id => section.
		 *
		 * @return array
		 */
		public function preview_sections( $sections ) {
			if ( self::is_pro() ) {
				return $sections;
			}
			$previews = array(
				'pro_team'       => __( 'Team permissions', 'support-ticket-system-for-woocommerce' ),
				'pro_ratings'    => __( 'Ratings', 'support-ticket-system-for-woocommerce' ),
				'pro_orders'     => __( 'Order actions', 'support-ticket-system-for-woocommerce' ),
				'pro_piping'     => __( 'Email piping', 'support-ticket-system-for-woocommerce' ),
				'pro_plans'      => __( 'Paid support', 'support-ticket-system-for-woocommerce' ),
				'pro_api'        => __( 'API and webhooks', 'support-ticket-system-for-woocommerce' ),
				'pro_automation' => __( 'Targets and auto-close', 'support-ticket-system-for-woocommerce' ),
				'pro_proactive'  => __( 'Proactive tickets', 'support-ticket-system-for-woocommerce' ),
				'pro_workflows'  => __( 'Workflow rules', 'support-ticket-system-for-woocommerce' ),
				'pro_hours'      => __( 'Working hours', 'support-ticket-system-for-woocommerce' ),
			);
			foreach ( $previews as $id => $label ) {
				if ( ! isset( $sections[ $id ] ) ) {
					$sections[ $id ] = array(
						'label'  => $label,
						'fields' => array(),
						'render' => array( $this, 'render_preview' ),
					);
				}
			}
			return $sections;
		}

		/**
		 * "You will need Helpdesk Pro." with a link to the Pro plugin page.
		 *
		 * @version 3.1.1
		 * @since   3.1.1
		 *
		 * @return string HTML.
		 */
		public static function pro_note() {
			$link = '<a href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer" data-stsw-pro-cta>' . esc_html__( 'Helpdesk Pro', 'support-ticket-system-for-woocommerce' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'support-ticket-system-for-woocommerce' ) . '</span></a>';
			/* translators: %s: "Helpdesk Pro", linked to the Pro plugin page. */
			return sprintf( esc_html__( 'You will need %s.', 'support-ticket-system-for-woocommerce' ), $link );
		}

		/**
		 * One locked setting row: a disabled control with no name (never posted or saved) and the Pro note.
		 *
		 * @version 3.1.1
		 * @since   3.1.1
		 *
		 * @param string $label   Setting name.
		 * @param string $hint    What it does ('' : none).
		 * @param string $control `switch`, `select`, `checks`, `text`, `email`, `number`, `password`, `textarea`, `time`.
		 * @param array  $choices Options of `select` and `checks`; for the inputs: `placeholder`, or two values for `time`.
		 */
		public static function pro_field( $label, $hint = '', $control = 'switch', $choices = array() ) {
			if ( self::is_pro() ) {
				return;
			}
			static $n = 0;
			$id   = 'hd-pro-preview-' . ( ++$n );
			$aria = ' aria-labelledby="' . esc_attr( $id ) . '-t"';
			$wide = false;
			switch ( $control ) {
				case 'select':
					$html = '<select class="select" id="' . esc_attr( $id ) . '" disabled' . $aria . '>';
					foreach ( $choices as $choice ) {
						$html .= '<option>' . esc_html( $choice ) . '</option>';
					}
					$html .= '</select>';
					break;
				case 'checks':
					$html = '<fieldset class="checks" id="' . esc_attr( $id ) . '" disabled' . $aria . '>';
					foreach ( $choices as $choice ) {
						$html .= '<label><input type="checkbox" disabled /> ' . esc_html( $choice ) . '</label>';
					}
					$html .= '</fieldset>';
					$wide  = true;
					break;
				case 'textarea':
					$html = '<textarea class="input" rows="3" id="' . esc_attr( $id ) . '" disabled' . $aria . '></textarea>';
					$wide = true;
					break;
				case 'time':
					$html = '';
					foreach ( $choices as $i => $time ) {
						$html .= '<input type="time" class="input" value="' . esc_attr( $time ) . '" disabled aria-label="' . esc_attr( 0 === $i ? __( 'Opens at', 'support-ticket-system-for-woocommerce' ) : __( 'Closes at', 'support-ticket-system-for-woocommerce' ) ) . '" />';
					}
					break;
				case 'text':
				case 'email':
				case 'number':
				case 'password':
					$html = '<input type="' . esc_attr( $control ) . '" class="' . ( 'number' === $control ? 'input input-num' : 'input' ) . '" id="' . esc_attr( $id ) . '" disabled' . $aria . ( isset( $choices['placeholder'] ) ? ' placeholder="' . esc_attr( $choices['placeholder'] ) . '"' : '' ) . ' />';
					break;
				default:
					$html = wp_kses(
						WPFactory_WC_STS_UI::toggle(
							'',
							false,
							array(
								'id'              => $id,
								'disabled'        => true,
								'aria-labelledby' => $id . '-t',
							)
						),
						WPFactory_WC_STS_UI::toggle_kses()
					);
			}
			echo '<div class="setting is-pro' . ( $wide ? ' full' : '' ) . '"><div><p class="row-title" id="' . esc_attr( $id ) . '-t">' . esc_html( $label ) . '</p>';
			if ( '' !== $hint ) {
				echo '<div class="row-meta">' . esc_html( $hint ) . '</div>';
			}
			echo '<div class="row-meta pro-note">' . self::pro_note() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in pro_note().
			echo '</div><div class="ctl">' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts.
		}

		/**
		 * Draws a locked Pro section in Settings or Automation, with the same names Pro uses.
		 *
		 * @version 3.1.1
		 * @since   3.1.1
		 *
		 * @param WPFactory_WC_STS_Init $init Settings page.
		 * @param string                $id   Section ID.
		 */
		public function render_preview( $init, $id ) {
			if ( self::is_pro() ) {
				return;
			}
			$roles = array();
			foreach ( wp_roles()->get_names() as $role_name ) {
				$roles[] = translate_user_role( $role_name );
			}
			$card = array(
				'id'    => $id,
				'class' => 'is-pro-card',
			);
			switch ( $id ) {
				case 'pro_team':
					$init->card_start( __( 'Team permissions', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'What each team role may do, and on which tickets. Administrators can always do everything.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Permissions by role', 'support-ticket-system-for-woocommerce' ), __( 'Limit a role to some actions, on its own tickets or on all tickets.', 'support-ticket-system-for-woocommerce' ), 'checks', array( __( 'View', 'support-ticket-system-for-woocommerce' ), __( 'Reply', 'support-ticket-system-for-woocommerce' ), __( 'Assign', 'support-ticket-system-for-woocommerce' ), __( 'Close', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Replies need approval', 'support-ticket-system-for-woocommerce' ), __( 'Replies from these roles wait as drafts until a team member without this setting sends them. Private notes are not held.', 'support-ticket-system-for-woocommerce' ), 'checks', $roles );
					break;
				case 'pro_ratings':
					$init->card_start( __( 'Ratings', 'support-ticket-system-for-woocommerce' ), $card );
					self::pro_field( __( 'Ask customers to rate closed tickets', 'support-ticket-system-for-woocommerce' ), __( 'One email when a ticket closes, with three answers: Good, Okay, Bad. Results in Helpdesk > Reports.', 'support-ticket-system-for-woocommerce' ) );
					break;
				case 'pro_orders':
					$init->card_start( __( 'Order actions', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'Staff can act on the order from the ticket. Every action asks for confirmation and is recorded as a private note on the ticket.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Allow refunds from tickets', 'support-ticket-system-for-woocommerce' ), __( 'Refunds use WooCommerce refunds; money goes back through the payment method when it supports refunds.', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Roles that may refund', 'support-ticket-system-for-woocommerce' ), __( 'Users also need permission to edit orders. Empty: administrators and shop managers.', 'support-ticket-system-for-woocommerce' ), 'checks', $roles );
					break;
				case 'pro_piping':
					$init->card_start( __( 'Email piping', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'Customers answer ticket emails from their inbox and the answer is added to the ticket. Use a mailbox only for support replies.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Read replies from a mailbox', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Mailbox address', 'support-ticket-system-for-woocommerce' ), __( 'Customers reply to this address (it becomes the Reply-To of ticket emails).', 'support-ticket-system-for-woocommerce' ), 'email', array( 'placeholder' => 'support@example.test' ) );
					self::pro_field( __( 'Protocol', 'support-ticket-system-for-woocommerce' ), '', 'select', array( 'IMAP', __( 'POP3', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Server', 'support-ticket-system-for-woocommerce' ), '', 'text', array( 'placeholder' => 'imap.example.test' ) );
					self::pro_field( __( 'Port', 'support-ticket-system-for-woocommerce' ), '', 'number', array( 'placeholder' => '993' ) );
					self::pro_field( __( 'Open a new ticket for emails that are not replies', 'support-ticket-system-for-woocommerce' ), __( 'Off: such emails are left in the mailbox.', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'More mailboxes (brands)', 'support-ticket-system-for-woocommerce' ), __( 'Each mailbox has its own address, sender name and server.', 'support-ticket-system-for-woocommerce' ), 'text', array( 'placeholder' => 'help@example.test' ) );
					break;
				case 'pro_plans':
					$init->card_start( __( 'Paid support', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'Sell priority support or support tickets as products, with a support period per product.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'A support ticket credit is needed to open a ticket', 'support-ticket-system-for-woocommerce' ), __( 'Customers with priority support never need a credit. Chats, emails and tickets your team opens never use credits.', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Product that sells more credits (ID)', 'support-ticket-system-for-woocommerce' ), __( 'Shown as a link when a customer has no credits left.', 'support-ticket-system-for-woocommerce' ), 'number' );
					break;
				case 'pro_api':
					$init->card_start( __( 'API and webhooks', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'A REST API to create and answer tickets, signed webhooks when tickets change, and an MCP server for AI agents.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Webhook addresses', 'support-ticket-system-for-woocommerce' ), __( 'One address per line.', 'support-ticket-system-for-woocommerce' ), 'textarea' );
					self::pro_field( __( 'Webhook secret', 'support-ticket-system-for-woocommerce' ), __( 'Signs each webhook so the receiver can check it came from your store.', 'support-ticket-system-for-woocommerce' ), 'password' );
					break;
				case 'pro_automation':
					$init->card_start( __( 'Support period and auto-close', 'support-ticket-system-for-woocommerce' ), $card );
					self::pro_field( __( 'Support period (days after purchase)', 'support-ticket-system-for-woocommerce' ), __( 'Customers cannot open a request about an item after this period. Each product can set its own period.', 'support-ticket-system-for-woocommerce' ), 'number' );
					self::pro_field( __( 'Close tickets waiting on the customer after (days)', 'support-ticket-system-for-woocommerce' ), __( 'When the store replied last and the customer stays silent.', 'support-ticket-system-for-woocommerce' ), 'number' );
					self::pro_field( __( 'Warn the customer this many days before closing', 'support-ticket-system-for-woocommerce' ), '', 'number', array( 'placeholder' => '2' ) );
					$init->card_end();
					$init->card_start( __( 'Team targets', 'support-ticket-system-for-woocommerce' ), array( 'class' => 'is-pro-card' ) );
					self::pro_field( __( 'Team target: first reply within (hours)', 'support-ticket-system-for-woocommerce' ), __( 'Internal target shown in the inbox only, never to customers. Late tickets show in an Overdue view.', 'support-ticket-system-for-woocommerce' ), 'number' );
					self::pro_field( __( 'Team target: answer customer replies within (hours)', 'support-ticket-system-for-woocommerce' ), __( 'Internal target shown in the inbox only.', 'support-ticket-system-for-woocommerce' ), 'number' );
					break;
				case 'pro_proactive':
					$statuses = function_exists( 'wc_get_order_statuses' ) ? array_values( wc_get_order_statuses() ) : array();
					$init->card_start( __( 'Proactive tickets', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'Open a ticket before the customer has to ask. One ticket per order and reason.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'When a payment fails', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'When an order stays in a status too long', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Status to watch', 'support-ticket-system-for-woocommerce' ), '', 'select', array_merge( array( __( 'Choose a status', 'support-ticket-system-for-woocommerce' ) ), $statuses ) );
					self::pro_field( __( 'Days in that status', 'support-ticket-system-for-woocommerce' ), '', 'number', array( 'placeholder' => '3' ) );
					self::pro_field( __( 'When a refund is requested', 'support-ticket-system-for-woocommerce' ), __( 'For returns plugins that add a "refund requested" or "return requested" order status.', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Message the customer', 'support-ticket-system-for-woocommerce' ), __( 'On: the customer gets an email with the ticket. Off: the ticket is for your team until someone replies.', 'support-ticket-system-for-woocommerce' ) );
					break;
				case 'pro_workflows':
					$init->card_start( __( 'Rules', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'When something happens to a ticket and every condition matches, the actions run in order. Each run is logged as a private note.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'When', 'support-ticket-system-for-woocommerce' ), '', 'select', array( __( 'A ticket is created', 'support-ticket-system-for-woocommerce' ), __( 'The customer replies', 'support-ticket-system-for-woocommerce' ), __( 'The team replies', 'support-ticket-system-for-woocommerce' ), __( 'The status changes', 'support-ticket-system-for-woocommerce' ), __( 'The customer waits longer than (hours)', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Then', 'support-ticket-system-for-woocommerce' ), __( 'Assign, tag, set the status or priority, send a saved reply, add a private note or close the ticket.', 'support-ticket-system-for-woocommerce' ), 'select', array( __( 'Assign to (username or email)', 'support-ticket-system-for-woocommerce' ), __( 'Add tag', 'support-ticket-system-for-woocommerce' ), __( 'Set status', 'support-ticket-system-for-woocommerce' ), __( 'Set priority', 'support-ticket-system-for-woocommerce' ), __( 'Send saved reply (title)', 'support-ticket-system-for-woocommerce' ), __( 'Add private note', 'support-ticket-system-for-woocommerce' ), __( 'Close the ticket', 'support-ticket-system-for-woocommerce' ) ) );
					break;
				case 'pro_hours':
					$init->card_start( __( 'Working hours', 'support-ticket-system-for-woocommerce' ), $card + array( 'intro' => __( 'When your team works. Reply targets and the Overdue view count only these hours. Times use the site time zone.', 'support-ticket-system-for-woocommerce' ) ) );
					self::pro_field( __( 'Count only working hours', 'support-ticket-system-for-woocommerce' ) );
					self::pro_field( __( 'Opening hours', 'support-ticket-system-for-woocommerce' ), __( 'Opening and closing time for each day of the week.', 'support-ticket-system-for-woocommerce' ), 'time', array( '09:00', '17:00' ) );
					self::pro_field( __( 'Holidays', 'support-ticket-system-for-woocommerce' ), __( 'One date per line, as 2026-12-25. These days count as closed.', 'support-ticket-system-for-woocommerce' ), 'textarea' );
					break;
				default:
					return;
			}
			$init->card_end();
		}

		/**
		 * "Companies" in the plugin header (a Pro feature, shown locked), for people who manage tickets.
		 *
		 * @param array $tabs Tabs.
		 *
		 * @return array
		 */
		public function companies_tab( $tabs ) {
			if ( ! isset( $tabs['companies'] ) && WPFactory_WC_STS_Inc::get_main_instance()->can_manage_tickets() ) {
				$tabs['companies'] = __( 'Companies', 'support-ticket-system-for-woocommerce' );
			}
			return $tabs;
		}

		/**
		 * "Pro features" in the plugin header, for people who manage the store.
		 *
		 * @param array $tabs Tabs.
		 *
		 * @return array
		 */
		public function header_tab( $tabs ) {
			if ( current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore WordPress.WP.Capabilities.Unknown
				$tabs['pro'] = __( 'Pro features', 'support-ticket-system-for-woocommerce' );
			}
			return $tabs;
		}

		/**
		 * What Pro adds, by area.
		 *
		 * @return array key => array( icon, title, points )
		 */
		public function features() {
			return array(
				'orders'     => array(
					'coin',
					__( 'Fix it from the ticket', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Order panel next to the conversation: items, payment, shipping, tracking.', 'support-ticket-system-for-woocommerce' ),
						__( 'Refunds, store credit, coupons and free replacement orders, each confirmed and logged.', 'support-ticket-system-for-woocommerce' ),
						__( 'Returns and exchanges, payment links for pre-sales questions.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'automation' => array(
					'zap',
					__( 'Automation', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Workflow rules: assign, tag, set priority, send a saved reply or close, on conditions you choose.', 'support-ticket-system-for-woocommerce' ),
						__( 'Reply targets with an Overdue view, working hours and holidays, automatic closing.', 'support-ticket-system-for-woocommerce' ),
						__( 'Tickets opened for you when a payment fails or an order is stuck.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'email'      => array(
					'mail',
					__( 'Tickets from email', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Email piping (IMAP or POP3): emails become tickets and replies, with attachments.', 'support-ticket-system-for-woocommerce' ),
						__( 'Several mailboxes, each with its own address and sender name.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'team'       => array(
					'users',
					__( 'Team', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Support agent role with permissions per role: view, reply, assign, close.', 'support-ticket-system-for-woocommerce' ),
						__( 'Draft then approve, watchers and CC, split and merge tickets.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'customers'  => array(
					'star',
					__( 'Customers and paid support', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Companies: colleagues share their tickets.', 'support-ticket-system-for-woocommerce' ),
						__( 'Sell priority support or ticket credits as WooCommerce products, support period per product.', 'support-ticket-system-for-woocommerce' ),
						__( 'Satisfaction ratings after each ticket.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'reports'    => array(
					'chart',
					__( 'Reports', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Tickets per day, median first reply and time to close, replies by team member, satisfaction results.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'ai'         => array(
					'sparkle',
					__( 'More AI', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'Use your own key (Anthropic, OpenAI, Google Gemini) or an AI plugin you already have, with a monthly spending limit.', 'support-ticket-system-for-woocommerce' ),
						__( 'A suggested resolution for tickets with an order: refund, replacement or store credit, checked against the order.', 'support-ticket-system-for-woocommerce' ),
					),
				),
				'developers' => array(
					'code',
					__( 'For developers', 'support-ticket-system-for-woocommerce' ),
					array(
						__( 'REST API to create and answer tickets, signed webhooks, and an MCP server for AI agents.', 'support-ticket-system-for-woocommerce' ),
					),
				),
			);
		}

		/**
		 * The page.
		 */
		public function render() {
			if ( ! current_user_can( 'manage_woocommerce' ) ) { // phpcs:ignore WordPress.WP.Capabilities.Unknown
				return;
			}
			$cta = '<a class="btn btn-primary" href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer" data-stsw-pro-cta>' . esc_html__( 'See Helpdesk Pro', 'support-ticket-system-for-woocommerce' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'support-ticket-system-for-woocommerce' ) . '</span></a>';
			echo '<div class="page narrow" data-stsw-pro-page>';
			WPFactory_WC_STS_UI::page_head( __( 'What Helpdesk Pro adds', 'support-ticket-system-for-woocommerce' ), __( 'Everything you use now keeps working, and AI replies are included in this plugin. Helpdesk Pro is a separate plugin that adds the following.', 'support-ticket-system-for-woocommerce' ), $cta, __( 'Pro features', 'support-ticket-system-for-woocommerce' ) );
			echo '<div class="stack"><div class="pro-features">';
			foreach ( $this->features() as $key => $feature ) {
				echo '<section class="card" data-feature="' . esc_attr( $key ) . '" aria-labelledby="hd-pro-' . esc_attr( $key ) . '"><div class="card-head"><h2 class="card-title" id="hd-pro-' . esc_attr( $key ) . '">' . esc_html( $feature[1] ) . '</h2></div><ul class="pro-points">';
				foreach ( $feature[2] as $point ) {
					echo '<li class="row">' . esc_html( $point ) . '</li>';
				}
				echo '</ul></section>';
			}
			echo '</div>';
			echo '<div class="banner banner-info"><span>' . esc_html__( 'Your tickets, replies and settings carry over when you install Pro.', 'support-ticket-system-for-woocommerce' ) . '</span><a class="btn btn-text btn-sm" href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer" data-stsw-pro-cta>' . esc_html__( 'See Helpdesk Pro', 'support-ticket-system-for-woocommerce' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'support-ticket-system-for-woocommerce' ) . '</span></a></div>';
			echo '</div></div>';
		}

		/**
		 * Companies (a Pro feature): the Pro screen with no companies, a line pointing to Pro and the form locked.
		 */
		public function render_companies() {
			if ( ! WPFactory_WC_STS_Inc::get_main_instance()->can_manage_tickets() ) {
				return;
			}
			$fields = array(
				'name'    => array( __( 'Name', 'support-ticket-system-for-woocommerce' ), '' ),
				'domains' => array( __( 'Email domains', 'support-ticket-system-for-woocommerce' ), __( 'Customers with these domains join automatically. Comma separated.', 'support-ticket-system-for-woocommerce' ) ),
				'members' => array( __( 'Members (account emails)', 'support-ticket-system-for-woocommerce' ), __( 'Comma separated. Emails without an account are skipped.', 'support-ticket-system-for-woocommerce' ) ),
			);
			echo '<div class="page narrow" data-stsw-companies-locked>';
			WPFactory_WC_STS_UI::page_head( __( 'No companies yet', 'support-ticket-system-for-woocommerce' ), __( 'Group customers of the same business. Their tickets show the company, and colleagues can see each other\'s tickets when sharing is on.', 'support-ticket-system-for-woocommerce' ), '', __( 'Companies', 'support-ticket-system-for-woocommerce' ) );
			echo '<div class="stack"><div class="banner banner-info"><span>' . esc_html__( 'Companies are part of Helpdesk Pro.', 'support-ticket-system-for-woocommerce' ) . '</span><a class="btn btn-text btn-sm" href="' . esc_url( self::URL ) . '" target="_blank" rel="noopener noreferrer" data-stsw-pro-cta>' . esc_html__( 'See Helpdesk Pro', 'support-ticket-system-for-woocommerce' ) . '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'support-ticket-system-for-woocommerce' ) . '</span></a></div>';
			echo '<div class="grid"><section class="card" aria-label="' . esc_attr__( 'Companies', 'support-ticket-system-for-woocommerce' ) . '"><div class="empty"><p class="row-title">' . esc_html__( 'No companies yet', 'support-ticket-system-for-woocommerce' ) . '</p>' . esc_html__( 'Companies you add show here, with their domains, members and tickets.', 'support-ticket-system-for-woocommerce' ) . '</div>';
			echo '<div class="card-foot"><span class="small muted">' . esc_html__( 'Customers who joined before a company was added are not grouped automatically.', 'support-ticket-system-for-woocommerce' ) . '</span><button type="button" class="btn btn-text btn-sm" disabled>' . esc_html__( 'Match existing customers', 'support-ticket-system-for-woocommerce' ) . '</button></div></section>';
			echo '<section class="card" aria-labelledby="hd-co-form-title"><div class="card-head"><h2 class="card-title" id="hd-co-form-title">' . esc_html__( 'Add company', 'support-ticket-system-for-woocommerce' ) . '</h2></div><fieldset class="card-body company-form" disabled><legend class="screen-reader-text">' . esc_html__( 'Add company (Helpdesk Pro)', 'support-ticket-system-for-woocommerce' ) . '</legend>';
			foreach ( $fields as $key => $field ) {
				echo '<div class="field"><label class="label" for="hd-co-' . esc_attr( $key ) . '">' . esc_html( $field[0] ) . '</label>';
				echo 'members' === $key ? '<textarea class="input" id="hd-co-' . esc_attr( $key ) . '" rows="3"></textarea>' : '<input type="text" class="input" id="hd-co-' . esc_attr( $key ) . '" />';
				echo '' !== $field[1] ? '<p class="hint">' . esc_html( $field[1] ) . '</p>' : '';
				echo '</div>';
			}
			echo '<div class="company-share"><span class="label" id="hd-co-shared-label">' . esc_html__( 'Members see each other\'s tickets', 'support-ticket-system-for-woocommerce' ) . '</span>' . wp_kses(
				WPFactory_WC_STS_UI::toggle(
					'',
					false,
					array(
						'aria-labelledby' => 'hd-co-shared-label',
						'disabled'        => true,
					)
				),
				WPFactory_WC_STS_UI::toggle_kses()
			) . '</div></fieldset>';
			echo '<div class="card-foot"><span></span><button type="button" class="btn btn-primary" disabled>' . esc_html__( 'Save company', 'support-ticket-system-for-woocommerce' ) . '</button></div></section></div></div></div>';
		}
	}

endif;

return WPFactory_WC_STS_Upgrade::get_instance();
