<?php

namespace PEB;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Enqueue {
    function __construct() {
        add_action( 'enqueue_block_editor_assets', [$this, 'enqueueBlockEditorAssets'] );
        add_action( 'admin_enqueue_scripts', [$this, 'adminEnqueueScripts']);
    }

	// Global viewer options for the block editor. The frontend gets them from render.php.
	function enqueueBlockEditorAssets() {
		wp_add_inline_script(
			'peb-pdf-embed-editor-script',
			'window.PEB_BLOCK_DATA = ' . wp_json_encode( [ 'globalViewerOptions' => pebGetGlobalViewerOptions() ] ) . ';',
			'before'
		);
	}

    function adminEnqueueScripts($screen){
        global $typenow;
        
        if ('pdf_embed' === $typenow) {

            wp_enqueue_script( 'admin-post-js', PEB_DIR_URL . 'build/admin-post.js', [], PEB_PLUGIN_VERSION, true );
            wp_enqueue_style( 'admin-post-css', PEB_DIR_URL . 'build/admin-post.css', [], PEB_PLUGIN_VERSION );

            if ($screen === "pdf_embed_page_peb_demo_page" || $screen === "pdf_embed_page_peb_settings_page") {
                wp_enqueue_script( 'bpl-admin-dashboard-js', PEB_DIR_URL . 'build/admin-dashboard.js', [ 'react', 'react-dom', 'wp-util' ], PEB_PLUGIN_VERSION, true );
                wp_enqueue_style( 'bpl-admin-dashboard-css', PEB_DIR_URL . 'build/admin-dashboard.css', [], PEB_PLUGIN_VERSION );
            }


        }
    }
  
}