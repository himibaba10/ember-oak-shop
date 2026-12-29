import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import type { BlockEditProps } from '@wordpress/blocks';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export type Attributes = {
	heading: string;
	nameLabel: string;
	emailLabel: string;
	messageLabel: string;
	buttonText: string;
	note: string;
	successTitle: string;
	successText: string;
};

export default function Edit( {
	attributes,
	setAttributes,
}: BlockEditProps< Attributes > ) {
	// One editable piece of text, saved in the attribute with the same name.
	const text = (
		name: keyof Attributes,
		label: string,
		tagName: 'h2' | 'span' | 'p',
		className: string
	) => (
		<RichText
			tagName={ tagName }
			className={ className }
			aria-label={ label }
			placeholder={ label }
			value={ attributes[ name ] }
			allowedFormats={ [] }
			onChange={ ( value: string ) =>
				setAttributes( { [ name ]: value } )
			}
		/>
	);

	return (
		<div { ...useBlockProps() }>
			{ /* Shown only after sending, so it is edited in the sidebar. */ }
			<InspectorControls>
				<PanelBody title={ __( 'After sending', 'ember-oak' ) }>
					<TextControl
						__next40pxDefaultSize
						label={ __( 'Thank you message', 'ember-oak' ) }
						value={ attributes.successTitle }
						onChange={ ( successTitle ) =>
							setAttributes( { successTitle } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						label={ __( 'Line below it', 'ember-oak' ) }
						value={ attributes.successText }
						onChange={ ( successText ) =>
							setAttributes( { successText } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			{ text(
				'heading',
				__( 'Form heading', 'ember-oak' ),
				'h2',
				'eo-contact-form__heading'
			) }
			<div className="eo-contact-form__fields">
				<div className="eo-contact-form__field">
					{ text(
						'nameLabel',
						__( 'Name label', 'ember-oak' ),
						'span',
						'eo-contact-form__label'
					) }
					<input type="text" disabled />
				</div>
				<div className="eo-contact-form__field">
					{ text(
						'emailLabel',
						__( 'Email label', 'ember-oak' ),
						'span',
						'eo-contact-form__label'
					) }
					<input type="email" disabled />
				</div>
				<div className="eo-contact-form__field is-wide">
					{ text(
						'messageLabel',
						__( 'Message label', 'ember-oak' ),
						'span',
						'eo-contact-form__label'
					) }
					<textarea disabled />
				</div>
			</div>
			<div className="eo-contact-form__footer">
				{ text(
					'buttonText',
					__( 'Button text', 'ember-oak' ),
					'span',
					'eo-contact-form__button wp-element-button'
				) }
				{ text(
					'note',
					__( 'Note beside the button', 'ember-oak' ),
					'p',
					'eo-contact-form__note'
				) }
			</div>
		</div>
	);
}
