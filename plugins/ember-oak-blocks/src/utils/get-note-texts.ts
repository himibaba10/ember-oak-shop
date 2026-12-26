import type { Note, RichTextValue } from '../types';

export default function getNoteTexts(
	notes: Note[],
	count: number
): RichTextValue[] {
	return Array.from(
		{ length: count },
		( _, index ) => notes[ index ]?.text ?? ''
	);
}
