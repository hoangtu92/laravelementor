<?php

// Written for Laravel: hands the app's widgets to Elementor.

// Their own section in the editor's widget panel.
add_action( 'elementor/elements/categories_registered', function ( $elements ) {
	if ( \LaravElementor\Elementor::registeredWidgets() ) {
		$elements->add_category( 'app', [ 'title' => config( 'app.name' ), 'icon' => 'eicon-apps' ] );
	}
} );

add_action( 'elementor/widgets/register', function ( $widgets ) {
	foreach ( \LaravElementor\Elementor::registeredWidgets() as $class ) {
		$widgets->register( new $class() );
	}
} );
