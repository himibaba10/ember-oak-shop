/**
 * Turn a snippet of HTML into plain text.
 */
import { decodeEntities } from '@wordpress/html-entities';

export default function getPlainText( html: string ): string {
	return decodeEntities( html.replace( /<[^>]+>/g, '' ) ).trim();
}
