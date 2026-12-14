<?php
/**
 * "Upgrade to Pro" tab. Information only: no Free feature is locked or limited.
 *
 * @package ReturnDesk
 */

defined( 'ABSPATH' ) || exit;

$returndesk_promo_url = 'https://windcodex.com/product/woocommerce-returns-plugin/?utm_source=plugin&utm_medium=pro-tab&utm_campaign=returndesk';
$returndesk_promo_cta = __( 'Get ReturnDesk PRO', 'windcodex-returndesk' );

// Situation, what happens with Free, what Pro does.
$returndesk_promo_cases = array(
	array( __( 'A customer wants a different size', 'windcodex-returndesk' ), __( 'A return, then a new order', 'windcodex-returndesk' ), __( 'One exchange request', 'windcodex-returndesk' ) ),
	array( __( 'You approve every simple request by hand', 'windcodex-returndesk' ), __( 'Manual review each time', 'windcodex-returndesk' ), __( 'Auto-approve returns or exchanges', 'windcodex-returndesk' ) ),
	array( __( 'Only one of three identical items is coming back', 'windcodex-returndesk' ), __( 'The whole quantity is requested', 'windcodex-returndesk' ), __( 'The customer picks the quantity', 'windcodex-returndesk' ) ),
	array( __( 'Returned items need to go back into stock', 'windcodex-returndesk' ), __( 'Update stock by hand', 'windcodex-returndesk' ), __( 'Automatic restock on approval', 'windcodex-returndesk' ) ),
);

// Group => feature => whether Free has it too. Pro has all of them.
$returndesk_promo_compare = array(
	__( 'Requests', 'windcodex-returndesk' ) => array(
		__( 'Self-service returns from My Account', 'windcodex-returndesk' ) => true,
		__( 'Return window, order statuses and sale items', 'windcodex-returndesk' ) => true,
		__( 'Exchange requests', 'windcodex-returndesk' ) => false,
		__( 'Part quantity requests', 'windcodex-returndesk' ) => false,
		__( 'Excluded products and categories', 'windcodex-returndesk' ) => false,
	),
	__( 'Handling', 'windcodex-returndesk' ) => array(
		__( 'Approve or reject, with email templates', 'windcodex-returndesk' ) => true,
		__( 'Auto-approve', 'windcodex-returndesk' ) => false,
		__( 'Automatic restock and auto-close', 'windcodex-returndesk' ) => false,
	),
	__( 'Refunds', 'windcodex-returndesk' ) => array(
		__( 'Store credit coupons', 'windcodex-returndesk' ) => false,
		__( 'Shipping fee in the refund amount', 'windcodex-returndesk' ) => false,
	),
);

$returndesk_promo_faq = array(
	__( 'Do I lose my current settings or requests?', 'windcodex-returndesk' ) => __( 'No. PRO uses the same settings and requests. Activating PRO switches the free plugin off and keeps your data.', 'windcodex-returndesk' ),
	__( 'Does the free plugin keep working?', 'windcodex-returndesk' ) => __( 'Yes. Nothing in the free plugin is limited or time-bound.', 'windcodex-returndesk' ),
	__( 'What is store credit here?', 'windcodex-returndesk' ) => __( 'A single-use WooCommerce coupon for the approved return amount.', 'windcodex-returndesk' ),
	__( 'Do customers need a new page?', 'windcodex-returndesk' ) => __( 'No. Requests stay in My Account, on the order screen.', 'windcodex-returndesk' ),
);

$returndesk_promo_yes = '<span class="dashicons dashicons-yes-alt gg-pro-yes" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Yes', 'windcodex-returndesk' ) . '</span>';
$returndesk_promo_no  = '<span aria-hidden="true">&ndash;</span><span class="screen-reader-text">' . esc_html__( 'No', 'windcodex-returndesk' ) . '</span>';
?>
<div class="gg-pro">

	<div class="gg-pro-card gg-pro-hero">
		<div class="gg-pro-hero-text">
			<span class="gg-pro-eyebrow"><?php esc_html_e( 'ReturnDesk PRO', 'windcodex-returndesk' ); ?></span>
			<h3><?php esc_html_e( 'Exchanges and faster returns', 'windcodex-returndesk' ); ?></h3>
			<p class="gg-pro-muted gg-pro-lead"><?php esc_html_e( 'Add exchanges, auto-approval and store credit to the return form your customers already use.', 'windcodex-returndesk' ); ?></p>
			<p class="gg-pro-actions">
				<a class="gg-pro-btn" href="<?php echo esc_url( $returndesk_promo_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $returndesk_promo_cta ); ?></a>
				<a class="gg-pro-btn-light" href="#gg-pro-compare"><?php esc_html_e( 'See what\'s included', 'windcodex-returndesk' ); ?></a>
			</p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-returndesk' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-returndesk' ); ?></li>
			</ul>
		</div>
		<div class="gg-pro-hero-art" aria-hidden="true">
			<span class="gg-pro-stripe gg-pro-stripe-1"></span>
			<span class="gg-pro-stripe gg-pro-stripe-2"></span>
			<div class="gg-pro-window">
				<div class="gg-pro-window-bar"><i></i><i></i><i></i><strong><?php esc_html_e( 'Requests', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Sample', 'windcodex-returndesk' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-randomize"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Exchange, 1 of 3 items', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Different size', 'windcodex-returndesk' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Auto approved', 'windcodex-returndesk' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-update"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'Return approved', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Items go back into stock', 'windcodex-returndesk' ); ?></span></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Restocked', 'windcodex-returndesk' ); ?></span></div>
				<div class="gg-pro-rule"><span class="gg-pro-sq"><span class="dashicons dashicons-clock"></span></span><span class="gg-pro-rule-text"><strong><?php esc_html_e( 'No activity for 14 days', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Pending request', 'windcodex-returndesk' ); ?></span></span><span class="gg-pro-tag"><?php esc_html_e( 'Closed', 'windcodex-returndesk' ); ?></span></div>
				<div class="gg-pro-strip"><span><?php esc_html_e( 'Refund with shipping fee', 'windcodex-returndesk' ); ?></span><span>$45.00</span></div>
			</div>
			<span class="gg-pro-float gg-pro-float-top"><span class="dashicons dashicons-cart"></span><?php esc_html_e( 'Inside WooCommerce', 'windcodex-returndesk' ); ?></span>
			<span class="gg-pro-float gg-pro-float-bottom"><span class="dashicons dashicons-yes"></span><span><strong><?php esc_html_e( 'Store credit', 'windcodex-returndesk' ); ?></strong><?php esc_html_e( 'Single-use coupon', 'windcodex-returndesk' ); ?></span></span>
		</div>
	</div>

	<div class="gg-pro-grid gg-pro-grid-3">
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-randomize" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Offer exchanges', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Not only returns', 'windcodex-returndesk' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-yes" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Approve automatically', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Skip the manual step', 'windcodex-returndesk' ); ?></span></div></div>
		<div class="gg-pro-card gg-pro-point"><span class="gg-pro-ico"><span class="dashicons dashicons-tickets-alt" aria-hidden="true"></span></span><div><strong><?php esc_html_e( 'Keep the sale', 'windcodex-returndesk' ); ?></strong><span><?php esc_html_e( 'Refund as store credit', 'windcodex-returndesk' ); ?></span></div></div>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Before and after', 'windcodex-returndesk' ); ?></span>
		<h3><?php esc_html_e( 'Stop handling every request by hand', 'windcodex-returndesk' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-cases">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Your situation', 'windcodex-returndesk' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With Free', 'windcodex-returndesk' ); ?></th>
					<th scope="col"><?php esc_html_e( 'With PRO', 'windcodex-returndesk' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $returndesk_promo_cases as $returndesk_promo_case ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $returndesk_promo_case[0] ); ?></th>
						<td data-label="<?php esc_attr_e( 'With Free', 'windcodex-returndesk' ); ?>"><?php echo esc_html( $returndesk_promo_case[1] ); ?></td>
						<td data-label="<?php esc_attr_e( 'With PRO', 'windcodex-returndesk' ); ?>"><?php echo esc_html( $returndesk_promo_case[2] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<div class="gg-pro-title">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'What you unlock', 'windcodex-returndesk' ); ?></span>
		<h3><?php esc_html_e( 'More options for every return', 'windcodex-returndesk' ); ?></h3>
	</div>
	<div class="gg-pro-grid">
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-randomize" aria-hidden="true"></span></span><?php esc_html_e( 'Exchanges', 'windcodex-returndesk' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Exchanges get their own window, rules, guidelines and reasons.', 'windcodex-returndesk' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Return window', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( '30 days', 'windcodex-returndesk' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Exchange window', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( '7 days', 'windcodex-returndesk' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-tickets-alt" aria-hidden="true"></span></span><?php esc_html_e( 'Store credit', 'windcodex-returndesk' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'On approval, the customer gets a single-use coupon for the amount.', 'windcodex-returndesk' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Return approved', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Coupon created', 'windcodex-returndesk' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Can be used', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( 'Once', 'windcodex-returndesk' ); ?></span></div>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-filter" aria-hidden="true"></span></span><?php esc_html_e( 'Rules and exclusions', 'windcodex-returndesk' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Exclude products or categories, allow part quantities and include shipping in the amount.', 'windcodex-returndesk' ); ?></p>
			<span class="gg-pro-tag"><?php esc_html_e( 'Gift cards excluded', 'windcodex-returndesk' ); ?></span> <span class="gg-pro-tag"><?php esc_html_e( 'Part quantity', 'windcodex-returndesk' ); ?></span> <span class="gg-pro-tag"><?php esc_html_e( 'Shipping fee', 'windcodex-returndesk' ); ?></span>
		</div>
		<div class="gg-pro-card gg-pro-box">
			<div class="gg-pro-head"><span class="gg-pro-sq"><span class="dashicons dashicons-clock" aria-hidden="true"></span></span><?php esc_html_e( 'Auto-close', 'windcodex-returndesk' ); ?></div>
			<p class="gg-pro-muted"><?php esc_html_e( 'Close pending requests that go quiet, after the number of days you set.', 'windcodex-returndesk' ); ?></p>
			<div class="gg-pro-line"><span><?php esc_html_e( 'No activity', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag"><?php esc_html_e( '14 days', 'windcodex-returndesk' ); ?></span></div>
			<div class="gg-pro-line"><span><?php esc_html_e( 'Request', 'windcodex-returndesk' ); ?></span><span class="gg-pro-tag gg-pro-good"><?php esc_html_e( 'Closed', 'windcodex-returndesk' ); ?></span></div>
		</div>
	</div>

	<div class="gg-pro-title" id="gg-pro-compare">
		<span class="gg-pro-eyebrow"><?php esc_html_e( 'Compare', 'windcodex-returndesk' ); ?></span>
		<h3><?php esc_html_e( 'Free vs PRO, side by side', 'windcodex-returndesk' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-compare">
		<table>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Feature', 'windcodex-returndesk' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Free', 'windcodex-returndesk' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Your plan', 'windcodex-returndesk' ); ?></span></th>
					<th scope="col"><?php esc_html_e( 'PRO', 'windcodex-returndesk' ); ?><span class="gg-pro-plan"><?php esc_html_e( 'Recommended', 'windcodex-returndesk' ); ?></span></th>
				</tr>
			</thead>
			<?php foreach ( $returndesk_promo_compare as $returndesk_promo_group => $returndesk_promo_features ) : ?>
				<tbody>
					<tr class="gg-pro-group">
						<th scope="rowgroup" colspan="2"><?php echo esc_html( $returndesk_promo_group ); ?></th>
						<td></td>
					</tr>
					<?php foreach ( $returndesk_promo_features as $returndesk_promo_feature => $returndesk_promo_in_free ) : ?>
						<tr>
							<th scope="row"><?php echo esc_html( $returndesk_promo_feature ); ?></th>
							<td><?php echo $returndesk_promo_in_free ? $returndesk_promo_yes : $returndesk_promo_no; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
							<td><?php echo $returndesk_promo_yes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built above from escaped parts. ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endforeach; ?>
		</table>
	</div>

	<div class="gg-pro-title">
		<h3><?php esc_html_e( 'Questions before you buy', 'windcodex-returndesk' ); ?></h3>
	</div>
	<div class="gg-pro-card gg-pro-faq">
		<?php $returndesk_promo_first = true; ?>
		<?php foreach ( $returndesk_promo_faq as $returndesk_promo_question => $returndesk_promo_answer ) : ?>
			<details<?php echo $returndesk_promo_first ? ' open' : ''; ?>>
				<summary><?php echo esc_html( $returndesk_promo_question ); ?></summary>
				<p class="gg-pro-muted"><?php echo esc_html( $returndesk_promo_answer ); ?></p>
			</details>
			<?php $returndesk_promo_first = false; ?>
		<?php endforeach; ?>
	</div>

	<div class="gg-pro-final">
		<span class="gg-pro-stripe gg-pro-stripe-1" aria-hidden="true"></span>
		<span class="gg-pro-stripe gg-pro-stripe-2" aria-hidden="true"></span>
		<div class="gg-pro-final-body">
			<h3><?php esc_html_e( 'Returns and exchanges in one place.', 'windcodex-returndesk' ); ?></h3>
			<p><?php esc_html_e( 'Your current settings and requests move to PRO.', 'windcodex-returndesk' ); ?></p>
			<ul class="gg-pro-trust">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M8.5 12l2.5 2.5 4.5-5"/></svg><?php esc_html_e( '14-day money-back guarantee', 'windcodex-returndesk' ); ?></li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 7l8.5 6 8.5-6"/></svg><?php esc_html_e( 'Priority email support', 'windcodex-returndesk' ); ?></li>
			</ul>
			<a class="gg-pro-btn-white" href="<?php echo esc_url( $returndesk_promo_url ); ?>" target="_blank" rel="noopener"><svg class="gg-pro-hand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 14a8 8 0 0 1-8 8"/><path d="M18 11v-1a2 2 0 0 0-4 0"/><path d="M14 10V9a2 2 0 0 0-4 0v1"/><path d="M10 9.5V4a2 2 0 0 0-4 0v10"/><path d="M18 11a2 2 0 0 1 4 0v3a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.9-6-2.3l-3.6-3.6a2 2 0 0 1 2.8-2.8L7 15"/></svg><?php esc_html_e( 'Get started with PRO', 'windcodex-returndesk' ); ?></a>
		</div>
	</div>
</div>
