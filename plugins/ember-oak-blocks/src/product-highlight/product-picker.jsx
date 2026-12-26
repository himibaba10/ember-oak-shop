import { ComboboxControl, Notice, Spinner } from '@wordpress/components';
import formatPrice from '../utils/format-price';
import useProducts from '../hooks/use-products';
import { decodeEntities } from '@wordpress/html-entities';
import { __, sprintf } from '@wordpress/i18n';

export default function ProductPicker( { productId, onChange } ) {
	const { products, failed } = useProducts();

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
		value: product.id,
		label: decodeEntities( product.name ),
	} ) );

	const selected = products.find( ( product ) => product.id === productId );

	return (
		<>
			<ComboboxControl
				label={ __( 'Product', 'ember-oak' ) }
				value={ productId ?? null }
				options={ options }
				onChange={ ( value ) => onChange( value ?? undefined ) }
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
