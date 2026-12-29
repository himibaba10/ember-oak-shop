<?php
// This file is generated. Do not modify it manually.
return array(
	'category-filter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/category-filter',
		'version' => '0.1.0',
		'title' => 'Category Filter',
		'category' => 'widgets',
		'icon' => 'filter',
		'description' => 'Links to each product category, with the number of products in it.',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide'
			)
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'contact-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/contact-form',
		'version' => '0.1.0',
		'title' => 'Contact Form',
		'category' => 'widgets',
		'icon' => 'email',
		'description' => 'Name, email and message. Messages arrive under Submissions.',
		'supports' => array(
			'interactivity' => true,
			'html' => false,
			'multiple' => false,
			'spacing' => array(
				'margin' => true
			)
		),
		'attributes' => array(
			'heading' => array(
				'type' => 'string',
				'default' => 'Send a message',
				'role' => 'content'
			),
			'nameLabel' => array(
				'type' => 'string',
				'default' => 'Name',
				'role' => 'content'
			),
			'emailLabel' => array(
				'type' => 'string',
				'default' => 'Email address',
				'role' => 'content'
			),
			'messageLabel' => array(
				'type' => 'string',
				'default' => 'Message',
				'role' => 'content'
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => 'Send message',
				'role' => 'content'
			),
			'successTitle' => array(
				'type' => 'string',
				'default' => 'Thank you. Your message is on its way.',
				'role' => 'content'
			),
			'successText' => array(
				'type' => 'string',
				'default' => 'We reply within two working days.',
				'role' => 'content'
			),
			'note' => array(
				'type' => 'string',
				'default' => 'This is a demo shop, so please don’t send real personal details.',
				'role' => 'content'
			)
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	),
	'free-delivery-meter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/free-delivery-meter',
		'version' => '0.1.0',
		'title' => 'Free Delivery Meter',
		'category' => 'woocommerce',
		'icon' => 'car',
		'description' => 'Shows how much more earns free delivery.',
		'parent' => array(
			'woocommerce/cart-totals-block'
		),
		'supports' => array(
			'html' => false,
			'multiple' => false
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'product-badge' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/product-badge',
		'version' => '0.1.0',
		'title' => 'Product Badge',
		'category' => 'widgets',
		'icon' => 'tag',
		'description' => 'One badge for a product: sold out, low stock, sale or new.',
		'supports' => array(
			'html' => false
		),
		'usesContext' => array(
			'postId'
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'product-facts' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/product-facts',
		'version' => '0.1.0',
		'title' => 'Product Facts',
		'category' => 'widgets',
		'icon' => 'info',
		'description' => 'Burn time, wax and wick in one row.',
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true
			)
		),
		'attributes' => array(
			'wax' => array(
				'type' => 'string',
				'default' => 'Soy'
			),
			'wick' => array(
				'type' => 'string',
				'default' => 'Cotton'
			)
		),
		'usesContext' => array(
			'postId'
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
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
			),
			'interactivity' => true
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
				'type' => 'string'
			),
			'mediaWidth' => array(
				'type' => 'number'
			),
			'mediaHeight' => array(
				'type' => 'number'
			),
			'mediaAlt' => array(
				'type' => 'string',
				'default' => ''
			),
			'eyebrow' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'notes' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => ''
			),
			'align' => array(
				'type' => 'string',
				'default' => 'wide'
			)
		),
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	),
	'scent-notes' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/scent-notes',
		'version' => '0.1.0',
		'title' => 'Scent Notes',
		'category' => 'widgets',
		'icon' => 'tag',
		'description' => 'The product\'s scent notes, as boxes or one line.',
		'styles' => array(
			array(
				'name' => 'boxes',
				'label' => 'Boxes',
				'isDefault' => true
			),
			array(
				'name' => 'line',
				'label' => 'One line'
			)
		),
		'supports' => array(
			'html' => false,
			'spacing' => array(
				'margin' => true
			)
		),
		'usesContext' => array(
			'postId'
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'story-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'ember-oak/story-card',
		'version' => '0.1.0',
		'title' => 'Story Card',
		'category' => 'design',
		'icon' => 'align-pull-left',
		'description' => 'An arched photo beside your own words.',
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'attributes' => array(
			'mediaId' => array(
				'type' => 'number'
			),
			'mediaSide' => array(
				'type' => 'string',
				'default' => 'left'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'wide'
			)
		),
		'textdomain' => 'ember-oak',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
