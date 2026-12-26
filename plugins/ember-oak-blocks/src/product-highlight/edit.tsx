import type { BlockEditProps } from '@wordpress/blocks';
import type {
	MediaItem,
	ProductHighlightAttributes,
	RichTextValue,
} from '../types';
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
import getImageAttributes from '../utils/get-image-attributes';
import getNoteTexts from '../utils/get-note-texts';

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
		title,
		description,
		notes,
		price,
		buttonText,
	} = attributes;

	const selectImage = ( media: MediaItem ) =>
		setAttributes( getImageAttributes( media ) );

	// Always show three note fields, whatever is stored.
	const noteTexts = getNoteTexts( notes, NOTE_COUNT );

	// Never change the array in place: build a new one so React sees the change.
	const updateNote = ( index: number, value: RichTextValue ) => {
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
						productId={ productId }
						onChange={ ( value ) =>
							setAttributes( { productId: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>

			{ mediaUrl && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ mediaId }
						mediaURL={ mediaUrl }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ selectImage }
					/>
				</BlockControls>
			) }

			<div { ...useBlockProps( { className: 'eo-highlight' } ) }>
				<div className="eo-highlight__media">
					{ mediaUrl ? (
						<img src={ mediaUrl } alt={ mediaAlt } />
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
					<RichText
						tagName="h2"
						className="eo-highlight__title"
						value={ title }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
						placeholder={ __( 'Candle name', 'ember-oak' ) }
						allowedFormats={ [] }
					/>
					<RichText
						tagName="p"
						className="eo-highlight__text"
						value={ description }
						onChange={ ( value ) =>
							setAttributes( { description: value } )
						}
						placeholder={ __( 'Short description', 'ember-oak' ) }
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
						<RichText
							tagName="span"
							className="eo-highlight__price"
							value={ price }
							onChange={ ( value ) =>
								setAttributes( { price: value } )
							}
							placeholder={ __( 'Price', 'ember-oak' ) }
							allowedFormats={ [] }
						/>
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
