import type { BlockEditProps } from '@wordpress/blocks';
import type { MediaItem, ProductHighlightAttributes } from '../../types';
import {
	BlockControls,
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import ProductPicker from './product-picker';
import getImageAttributes from '../../utils/get-image-attributes';
import getNoteTexts from '../../utils/get-note-texts';
import getPlainText from '../../utils/get-plain-text';
import formatPrice from '../../utils/format-price';
import useProducts from '../../hooks/use-products';
import { decodeEntities } from '@wordpress/html-entities';

const NOTE_COUNT = 3;

export default function Edit( {
	attributes,
	setAttributes,
}: BlockEditProps< ProductHighlightAttributes > ) {
	const {
		productId,
		mediaId,
		mediaUrl,
		mediaAlt,
		eyebrow,
		description,
		notes,
		buttonText,
	} = attributes;

	const selectImage = ( media: MediaItem ) =>
		setAttributes( getImageAttributes( media ) );

	const { products, failed } = useProducts();
	const product = products?.find( ( item ) => item.id === productId );

	// The block's own photo wins; otherwise preview the product's.
	const photoUrl = mediaUrl || product?.images[ 0 ]?.src;
	const photoAlt = mediaUrl ? mediaAlt : product?.images[ 0 ]?.alt;

	const resetImage = () =>
		setAttributes( {
			mediaId: undefined,
			mediaUrl: undefined,
			mediaAlt: '',
			mediaWidth: undefined,
			mediaHeight: undefined,
		} );

	// Always show three note fields, whatever is stored.
	const noteTexts = getNoteTexts( notes, NOTE_COUNT );

	// Never change the array in place: build a new one so React sees the change.
	const updateNote = ( index: number, value: string ) => {
		setAttributes( {
			notes: noteTexts.map( ( text, i ) => ( {
				text: i === index ? value : text,
			} ) ),
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'WooCommerce product', 'ember-oak' ) }>
					<ProductPicker
						products={ products }
						failed={ failed }
						productId={ productId }
						onChange={ ( value ) =>
							setAttributes( { productId: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			{ photoUrl && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ mediaId }
						mediaURL={ mediaUrl }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ selectImage }
						onReset={ mediaUrl ? resetImage : undefined }
						name={
							mediaUrl
								? __( 'Replace', 'ember-oak' )
								: __( 'Use my own photo', 'ember-oak' )
						}
					/>
				</BlockControls>
			) }

			<div { ...useBlockProps( { className: 'eo-highlight' } ) }>
				<div className="eo-highlight__media">
					{ photoUrl ? (
						<img src={ photoUrl } alt={ photoAlt } />
					) : (
						<MediaPlaceholder
							labels={ {
								title: __( 'Candle photo', 'ember-oak' ),
							} }
							allowedTypes={ [ 'image' ] }
							accept="image/*"
							onSelect={ selectImage }
						/>
					) }
				</div>

				<div className="eo-highlight__body">
					<RichText
						tagName="p"
						className="eo-highlight__eyebrow"
						value={ eyebrow }
						onChange={ ( value ) =>
							setAttributes( { eyebrow: value } )
						}
						placeholder={ __( 'Candle of the month', 'ember-oak' ) }
						allowedFormats={ [] }
					/>
					{ /* Name and price belong to the product, so they are not typed here. */ }
					<h2 className="eo-highlight__title">
						{ product
							? decodeEntities( product.name )
							: __( 'Choose a product', 'ember-oak' ) }
					</h2>
					<RichText
						tagName="p"
						className="eo-highlight__text"
						value={ description }
						onChange={ ( value ) =>
							setAttributes( { description: value } )
						}
						placeholder={
							( product &&
								getPlainText( product.short_description ) ) ||
							__( 'Short description', 'ember-oak' )
						}
					/>
					<ul className="eo-highlight__notes">
						{ noteTexts.map( ( text, index ) => (
							<RichText
								key={ index }
								tagName="li"
								value={ text }
								onChange={ ( value ) =>
									updateNote( index, value )
								}
								placeholder={ sprintf(
									/* translators: %d: note number. */
									__( 'Scent note %d', 'ember-oak' ),
									index + 1
								) }
								allowedFormats={ [] }
							/>
						) ) }
					</ul>
					<div className="eo-highlight__buy">
						{ product && (
							<span className="eo-highlight__price">
								{ formatPrice( product.prices ) }
							</span>
						) }
						<RichText
							tagName="span"
							className="eo-highlight__button wp-element-button"
							value={ buttonText }
							onChange={ ( value ) =>
								setAttributes( { buttonText: value } )
							}
							placeholder={ __( 'Add to basket', 'ember-oak' ) }
							allowedFormats={ [] }
						/>
					</div>
				</div>
			</div>
		</>
	);
}
