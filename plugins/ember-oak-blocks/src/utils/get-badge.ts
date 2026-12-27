import { __ } from '@wordpress/i18n';
import type { StoreProduct } from '../types';

export default function getBadge( product: StoreProduct ) {
	if ( ! product.is_in_stock ) {
		return { type: 'out', label: __( 'Sold out', 'ember-oak' ) };
	}

	// The Store API only sends a number here when stock is running low.
	if ( product.low_stock_remaining !== null ) {
		return { type: 'low', label: __( 'Only a few left', 'ember-oak' ) };
	}

	if ( product.on_sale ) {
		return { type: 'sale', label: __( 'Sale', 'ember-oak' ) };
	}

	if ( product.tags.some( ( tag ) => tag.slug === 'new' ) ) {
		return { type: 'new', label: __( 'New in', 'ember-oak' ) };
	}

	return null;
}
