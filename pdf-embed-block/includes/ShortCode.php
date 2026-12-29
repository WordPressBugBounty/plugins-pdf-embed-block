<?php
namespace PEB;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Shortcode {
    function __construct() {
        add_shortcode('pdf_embed', [$this, 'peb_shortcode']);
    }

    function peb_shortcode($atts){
        $post_id = absint( $atts['id'] ?? 0 );

        // get_post( 0 ) would return the current post.
        $post = $post_id ? get_post( $post_id ) : null;

        if ( ! $post ) {
            return '';
        }

        if ( post_password_required( $post ) ) {
            return get_the_password_form( $post );
        }

        switch ( $post->post_status ) {
            case 'publish':
                return $this->displayContent( $post );
                
            case 'private':
                if (current_user_can('read_private_posts')) {
                    return $this->displayContent( $post );
                }
                return '';
                
            case 'draft':
            case 'pending':
            case 'future':
                if ( current_user_can( 'edit_post', $post_id ) ) {
                    return $this->displayContent( $post );
                }
                return '';
                
            default:
                return '';
        }
    }

    function displayContent( $post ){
        $blocks = parse_blocks( $post->post_content );

        if ( empty( $blocks[0] ) ) {
            return '';
        }

        // Older sites may use the id of a page or pattern that starts with the block. Show nothing else from it.
        if ( 'pdf_embed' !== $post->post_type && 'peb/pdf-embed' !== $blocks[0]['blockName'] ) {
            return '';
        }

        return render_block( $blocks[0] );
    }
}
