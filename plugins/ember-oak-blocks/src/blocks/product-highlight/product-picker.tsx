import { ComboboxControl, Notice, Spinner } from '@wordpress/components';
import formatPrice from '../../utils/format-price';
import type { StoreProduct } from '../../types';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';

interface Props {
	products: StoreProduct[] | null;
	failed: boolean;
	productId?: number;
	onChange: ( productId?: number ) => void;
}

export default function ProductPicker( {
	products,
	failed,
	productId,
	onChange,
}: Props ) {
	if ( failed ) {
		return (
			<Notice status="error" isDismissible={ false }>
				{ __(
					'Could not load products. Is WooCommerce active?',
					'ember-oak'
				) }
			</Notice>
		);
	}

	if ( ! products ) {
		return <Spinner />;
	}

	const options = products.map( ( product ) => ( {
		value: String( product.id ),
		label: decodeEntities( product.name ),
	} ) );

	const selected = products.find( ( product ) => product.id === productId );

	return (
		<>
			<ComboboxControl
				label={ __( 'Product', 'ember-oak' ) }
				value={ productId ? String( productId ) : null }
				options={ options }
				onChange={ ( value ) =>
					onChange( value ? Number( value ) : undefined )
				}
			/>
			{ selected && (
				<p>
					{ sprintf(
						/* translators: %s: product price. */
						__( 'Current price: %s', 'ember-oak' ),
						formatPrice( selected.prices )
					) }
				</p>
			) }
		</>
	);
}
