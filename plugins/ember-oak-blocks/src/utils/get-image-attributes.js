export default function getImageAttributes( media ) {
	const size = media.sizes?.large ?? media.sizes?.full ?? media;

	return {
		mediaId: media.id,
		mediaUrl: size.url,
		mediaAlt: media.alt ?? '',
		mediaWidth: size.width,
		mediaHeight: size.height,
	};
}
