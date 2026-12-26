<?php
// This file is generated. Do not modify it manually.
return array(
	'product-highlight' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/product-highlight',
		'version' => '0.1.0',
		'title' => 'Product Highlight',
		'category' => 'widgets',
		'icon' => 'store',
		'description' => 'Feature one candle with its photo, scent notes and price.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			)
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'attributes' => array(
			'productId' => array(
				'type' => 'number'
			),
			'mediaId' => array(
				'type' => 'number'
			),
			'mediaUrl' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'img',
				'attribute' => 'src'
			),
			'mediaAlt' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'img',
				'attribute' => 'alt',
				'default' => ''
			),
			'mediaWidth' => array(
				'type' => 'number'
			),
			'mediaHeight' => array(
				'type' => 'number'
			),
			'eyebrow' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.eo-highlight__eyebrow'
			),
			'title' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.eo-highlight__title'
			),
			'description' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.eo-highlight__text'
			),
			'notes' => array(
				'type' => 'array',
				'source' => 'query',
				'selector' => '.eo-highlight__notes li',
				'query' => array(
					'text' => array(
						'type' => 'rich-text',
						'source' => 'rich-text'
					)
				),
				'default' => array(
					
				)
			),
			'price' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.eo-highlight__price'
			),
			'buttonText' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.eo-highlight__button'
			),
			'buttonUrl' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => '.eo-highlight__button',
				'attribute' => 'href',
				'default' => '#'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'wide'
			)
		)
	)
);
