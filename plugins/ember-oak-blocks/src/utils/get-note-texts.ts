import type { Note } from '../types';

export default function getNoteTexts( notes: Note[], count: number ): string[] {
	return Array.from(
		{ length: count },
		( _, index ) => notes[ index ]?.text ?? ''
	);
}
