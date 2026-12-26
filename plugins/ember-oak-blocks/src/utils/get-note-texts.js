export default function getNoteTexts( notes, count ) {
	return Array.from(
		{ length: count },
		( _, index ) => notes[ index ]?.text ?? ''
	);
}
