import { useBlockProps, RichText } from '@wordpress/block-editor';

export default function save({ attributes }) {
	const { otherSiteTitle, titleFontSize } = attributes;
	const blockStyle = {};
	if (titleFontSize) {
		blockStyle.fontSize = `${titleFontSize}`;
	}

	return (
		<RichText.Content
			{ ...useBlockProps.save({ style: blockStyle }) }
			tagName="p"
			value={otherSiteTitle}
		/>
	);
}

