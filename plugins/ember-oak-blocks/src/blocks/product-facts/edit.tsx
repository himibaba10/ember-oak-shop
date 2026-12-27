import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import useProductMeta from '../../hooks/use-product-meta';

interface EditProps {
	attributes: { wax: string; wick: string };
	setAttributes: ( next: { wax?: string; wick?: string } ) => void;
	context: { postId?: number };
}

export default function Edit( {
	attributes,
	setAttributes,
	context,
}: EditProps ) {
	const meta = useProductMeta( context.postId );
	// 45 is sample text for the template editor.
	const hours = meta ? meta._eo_burn_time : 45;

	const facts = [
		[
			__( 'Burn time', 'ember-oak' ),
			hours
				? sprintf(
						/* translators: %d: number of hours. */
						__( 'About %d hours', 'ember-oak' ),
						hours
					)
				: '',
		],
		[ __( 'Wax', 'ember-oak' ), attributes.wax ],
		[ __( 'Wick', 'ember-oak' ), attributes.wick ],
	].filter( ( [ , value ] ) => value );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Materials', 'ember-oak' ) }>
					<TextControl
						label={ __( 'Wax', 'ember-oak' ) }
						value={ attributes.wax }
						onChange={ ( wax ) => setAttributes( { wax } ) }
					/>
					<TextControl
						label={ __( 'Wick', 'ember-oak' ) }
						value={ attributes.wick }
						onChange={ ( wick ) => setAttributes( { wick } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<dl { ...useBlockProps() }>
				{ facts.map( ( [ label, value ] ) => (
					<div key={ label }>
						<dt>{ label }</dt>
						<dd>{ value }</dd>
					</div>
				) ) }
			</dl>
		</>
	);
}
