<?php
/**
 * Plugin Name: Worknoon Live Chat Widget
 * Description: Real-time customer communication bridge connecting WooCommerce storefront actions straight to the Worknoon Agent Workspace.
 * Version:     1.0.0
 * Author:      Ufuoma Gideon Iboyi
 * License:     GPL2
 */

// Exit if accessed directly to secure database thread boundaries
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WorknoonChatWidget {
    
    public function __construct() {
        // Enqueue the React widget script straight into the storefront layout footer
        add_action( 'wp_footer', array( $this, 'render_chat_widget_container' ) );
    }

    public function render_chat_widget_container() {
        $product_context = 'null';

        // Context Scraper: Intercept item metadata if looking at a single product view
        if ( is_product() ) {
            global $product;
            $product_context = json_encode( array(
                'id'    => (string)$product->get_id(),
                'title' => $product->get_name(),
                'price' => strip_tags( wc_price( $product->get_price() ) ) . ' USD'
            ) );
        }
        ?>
        <div id="worknoon-chat-root"></div>

        <script type="module">
            import React from 'https://esm.sh/react@18.2.0';
            import ReactDOM from 'https://esm.sh/react-dom@18.2.0/client';
            
            // Connects directly to the local Vite asset pipeline stream during testing
            import ChatWidget from 'http://localhost:5173/src/components/ChatWidget.jsx';

            const container = document.getElementById('worknoon-chat-root');
            const root = ReactDOM.createRoot(container);
            
            root.render(
                React.createElement(ChatWidget, { 
                    wpProductContext: <?php echo $product_context; ?> 
                })
            );
        </script>
        <?php
    }
}

// Instantiate the core plugin architecture loops safely
new WorknoonChatWidget();