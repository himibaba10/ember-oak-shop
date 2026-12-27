/** The parts of a media library item that we read. */
export interface MediaSize {
	url: string;
	width?: number;
	height?: number;
}

export interface MediaItem extends MediaSize {
	id: number;
	alt?: string;
	sizes?: { large?: MediaSize; full?: MediaSize };
}
