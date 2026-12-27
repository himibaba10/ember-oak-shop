import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import useProductMeta from '../../hooks/use-product-meta';

interface EditProps {
	context: { postId?: number };
}

export default function Edit( { context }: EditProps ) {
	const meta = useProductMeta( context.postId );
	const sample = __( 'Cedar, Smoke, Vanilla', 'ember-oak' );
	const notes = ( meta ? ( meta._eo_scent_notes ?? '' ) : sample )
		.split( ',' )
		.map( ( note ) => note.trim() )
		.filter( Boolean );

	return (
		<ul { ...useBlockProps() }>
			{ notes.map( ( note, index ) => (
				<li key={ index }>{ note }</li>
			) ) }
		</ul>
	);
}
