<?php
/**
 * Orders History Template
 * Overrides WooCommerce default myaccount/orders.php with Smartcare styled order table and status badges.
 *
 * @package Smartcare
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders ); ?>

<div class="sv-wc-card-title">
	<span><?php esc_html_e( 'Order History', 'smartcare' ); ?></span>
</div>

<?php if ( $has_orders ) : ?>

	<div style="overflow-x:auto">
		<table class="woocommerce-orders-table woocommerce-MyAccount-orders shop_table shop_table_responsive my_account_orders account-orders-table sv-orders-table">
			<thead>
				<tr>
					<?php foreach ( wc_get_account_orders_columns() as $column_id => $column_name ) : ?>
						<th class="woocommerce-orders-table__header woocommerce-orders-table__header-<?php echo esc_attr( $column_id ); ?>">
							<span class="nobr"><?php echo esc_html( $column_name ); ?></span>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>

			<tbody>
				<?php
				foreach ( $customer_orders->orders as $customer_order ) {
					$order      = wc_get_order( $customer_order );
					$item_count = $order->get_item_count();
					?>
					<tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php echo esc_attr( $order->get_status() ); ?> order">
						<?php foreach ( wc_get_account_orders_columns() as $column_id => $column_name ) : ?>
							<td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-<?php echo esc_attr( $column_id ); ?>" data-title="<?php echo esc_attr( $column_name ); ?>">
								<?php if ( has_action( 'woocommerce_my_account_my_orders_column_' . $column_id ) ) : ?>
									<?php do_action( 'woocommerce_my_account_my_orders_column_' . $column_id, $order ); ?>

								<?php elseif ( 'order-number' === $column_id ) : ?>
									<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" style="font-weight:700;color:#2997ff">
										#<?php echo esc_html( $order->get_order_number() ); ?>
									</a>

								<?php elseif ( 'order-date' === $column_id ) : ?>
									<time datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>" style="color:#9aa0a6">
										<?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?>
									</time>

								<?php elseif ( 'order-status' === $column_id ) : 
									$status_slug = $order->get_status();
								?>
									<span class="sv-status-pill <?php echo esc_attr( $status_slug ); ?>">
										<?php echo esc_html( wc_get_order_status_name( $status_slug ) ); ?>
									</span>

								<?php elseif ( 'order-total' === $column_id ) : ?>
									<strong style="color:#ffffff">
										<?php
										/* translators: 1: formatted order total 2: total order items */
										echo wp_kses_post( sprintf( _n( '%1$s for %2$s item', '%1$s for %2$s items', $item_count, 'smartcare' ), $order->get_formatted_order_total(), $item_count ) );
										?>
									</strong>

								<?php elseif ( 'order-actions' === $column_id ) : ?>
									<?php
									$actions = wc_get_account_orders_actions( $order );

									if ( ! empty( $actions ) ) {
										foreach ( $actions as $key => $action ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
											echo '<a href="' . esc_url( $action['url'] ) . '" class="woocommerce-button button btn btn-outline ' . sanitize_html_class( $key ) . '" style="padding:6px 14px;font-size:12px;border-radius:6px">' . esc_html( $action['name'] ) . '</a>';
										}
									}
									?>
								<?php endif; ?>
							</td>
						<?php endforeach; ?>
					</tr>
					<?php
				}
				?>
			</tbody>
		</table>
	</div>

	<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>

	<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
		<div class="woocommerce-pagination woocommerce-pagination--without-numbers woocommerce-Pagination" style="display:flex;justify-content:space-between;margin-top:20px">
			<?php if ( 1 !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--previous woocommerce-Button woocommerce-Button--previous button btn btn-outline" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page - 1 ) ); ?>"><?php esc_html_e( 'Previous', 'smartcare' ); ?></a>
			<?php endif; ?>

			<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
				<a class="woocommerce-button woocommerce-button--next woocommerce-Button woocommerce-Button--next button btn btn-outline" href="<?php echo esc_url( wc_get_endpoint_url( 'orders', $current_page + 1 ) ); ?>"><?php esc_html_e( 'Next', 'smartcare' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

<?php else : ?>

	<div style="text-align:center;padding:30px 10px">
		<p style="color:var(--grey);font-size:15px;margin-bottom:18px"><?php esc_html_e( 'No order has been made yet.', 'smartcare' ); ?></p>
		<a class="woocommerce-Button button btn btn-dark" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', home_url( '/products/' ) ) ); ?>">
			<?php esc_html_e( 'Explore All Models', 'smartcare' ); ?>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
