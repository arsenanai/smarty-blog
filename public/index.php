<?php
require __DIR__ . '/../src/bootstrap.php';

$path = rtrim( parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' ) ?: '/';
$segments = explode( '/', ltrim( $path, '/' ) );

$handler = match ( $segments[0] ) {
	''         => 'home.php',
	'category' => ! empty( $segments[1] ) ? 'category.php' : null,
	'article'  => ! empty( $segments[1] ) ? 'article.php' : null,
	default    => null
};

if ( $handler ) {
	$slug = $segments[1] ?? null;
	require __DIR__ . "/../src/handlers/$handler";
} else {
	http_response_code( 404 );
	$smarty->display( '404.tpl' );
}