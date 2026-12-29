<?php

if (!defined('ABSPATH')) exit;

if( !class_exists( 'PEB_PDFEmbed' ) ){
    class PEB_PDFEmbed{
        function __construct(){
            $this -> loaded_classes();
        }

        function loaded_classes(){
			require_once PEB_DIR_PATH . 'includes/AdminMenu.php';
			require_once PEB_DIR_PATH . 'includes/CustomColumn.php';
			require_once PEB_DIR_PATH . 'includes/Enqueue.php';
			require_once PEB_DIR_PATH . 'includes/Init.php';
			require_once PEB_DIR_PATH . 'includes/RestAPI.php';
			require_once PEB_DIR_PATH . 'includes/ShortCode.php';

			new PEB\Init();
			new PEB\Enqueue();
			new PEB\AdminMenu();
			new PEB\ShortCode();
			new PEB\CustomColumn();
			new PEB\RestAPI();
		}

    }
    new PEB_PDFEmbed();
}

if ( ! function_exists( 'pebGetGlobalViewerOptions' ) ) {
	function pebGetGlobalViewerOptions() {
		$defaults = [
			'showDownloadPDF' => false,
			'showPrintPDF'    => false,
			'showFullScreen'  => true,
			'forceGlobal'     => false,
		];
		$saved = get_option( 'peb_global_viewer_options', [] );
		if ( ! is_array( $saved ) ) {
			$saved = [];
		}
		return array_merge( $defaults, $saved );
	}
}

if ( ! function_exists( 'pdfeb_clean_attributes' ) ) {
	/**
	 * Checks the saved block values before they are printed.
	 * Keep in step with src/pdf-embed/utils/sanitize.js, which runs the same checks in the browser.
	 */
	function pdfeb_clean_attributes( $attributes ) {
		$attributes = is_array( $attributes ) ? $attributes : [];

		// A positive number with a unit.
		foreach ( [ 'width' => '100%', 'height' => '469px' ] as $name => $default ) {
			$size = isset( $attributes[ $name ] ) && is_string( $attributes[ $name ] ) ? trim( $attributes[ $name ] ) : '';

			$attributes[ $name ] = preg_match( '/^(\d+(\.\d*)?|\.\d+)(px|%|em|rem|vh|vw)$/iD', $size ) && (float) $size > 0 ? $size : $default;
		}

		$alignment               = $attributes['alignment'] ?? '';
		$attributes['alignment'] = in_array( $alignment, [ 'left', 'center', 'right' ], true ) ? $alignment : 'center';

		$c_id              = $attributes['cId'] ?? '';
		$attributes['cId'] = is_string( $c_id ) && preg_match( '/^[A-Za-z0-9_-]{1,64}$/D', $c_id ) ? $c_id : '';

		// http, https or an address on this site. The address itself is not changed, so saved PDFs keep working.
		$url    = $attributes['file']['url'] ?? '';
		$scheme = is_string( $url ) && preg_match( '/^([a-z][a-z0-9+.-]*):/i', preg_replace( '/[\x00-\x20]+/', '', $url ), $match ) ? strtolower( $match[1] ) : '';

		if ( ! is_string( $url ) || ! in_array( $scheme, [ '', 'http', 'https' ], true ) ) {
			$attributes['file']['url'] = '';
		}

		return $attributes;
	}
}
