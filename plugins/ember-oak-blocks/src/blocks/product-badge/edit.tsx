import { useBlockProps } from '@wordpress/block-editor';
import useProduct from '../../hooks/use-product';
import getBadge from '../../utils/get-badge';

interface EditProps {
	context: { postId?: number };
}

export default function Edit( { context }: EditProps ) {
	const product = useProduct( context.postId );
	const badge = product && getBadge( product );

	const blockProps = useBlockProps( {
		className: badge ? `eo-badge eo-badge--${ badge.type }` : undefined,
	} );

	return <div { ...blockProps }>{ badge?.label }</div>;
}
