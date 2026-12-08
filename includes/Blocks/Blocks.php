<?php

namespace GesimaticStaticForms\Blocks;

// Prevent direct access 
if ( ! defined( 'ABSPATH' ) ) {die;} ; 

use GesimaticStaticForms\Core\Setup;

/**
 * Class Gesimatic_Server_Blocks
 *
 * This class contains the code necessary to create the server side gesimatic server blocks
 *
 * @package Gesimatic-server
 */
class Blocks extends Setup{

  /**
     * Class constructor.
     *
     * Add the necessary hooks
     * 
     */
    function __construct(){
        //call to parent constructor
        parent::__construct();

 		// Register GesimaticSever API REST endpoints
        add_action('init',array($this,'register_blocks'));
       
    }

    /**
	 * registers the blocks and block assets 
	 * 
	 * This method registers the Gesimatic Static Forms Blocks and the necesary assets to work.
	 *
	 * @return void
	 */
    function register_blocks(){

        // Frontend script
        wp_register_script(
            'gesimatic-user-register-js',
            GESIMATIC_STATIC_FORMS_URL.'blocks/user-register/gesimatic-static-forms-user-register.js',
            [ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components' ],
            GESIMATIC_STATIC_FORMS_VERSION
        );

        wp_register_script(
            'gesimatic-user-register-editor',
            GESIMATIC_STATIC_FORMS_URL.'blocks/user-register/build/index.js',
            [ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components' ],
            GESIMATIC_STATIC_FORMS_VERSION
        );

//        $wp_roles = wp_roles();
//        $all_roles = $wp_roles->get_names();
//        error_log ('Blocks->register_blocks() executed, $all_roles: '.var_export($all_roles,true));

        $allowed_roles = self::get_allowed_roles();

        wp_localize_script(
            'gesimatic-user-register-editor',
            'gesimaticRoles',
            $allowed_roles,
        );
/*
        wp_register_style(
            'gesimatic-user-register-style',
            GESIMATIC_STATIC_FORMS_URL.'blocks/user-register/build/index.css',
            [],
            GESIMATIC_STATIC_FORMS_VERSION
        );
*/
        register_block_type(GESIMATIC_STATIC_FORMS_PATH. '/blocks/user-register',['render_callback' => [$this,'user_register_render_cb']]);
    }

    /**
	 * renders the user-register block 
	 * 
	 * This method gets the user-register attributes an render to frontend the block.
	 *
	 * @return void
	 */
    function user_register_render_cb($atts){
        global $post;

        $background_style = '';
        $background_color = $atts['backgroundColor'] ?? '';
        // Allow color functions and CSS variables within a single declaration.
        if (is_string($background_color) && preg_match('~\A[a-z0-9_#%.,/()+* -]+\z~i', $background_color)) {
            $background_style = 'background-color:' . $background_color;
        }

        $output = '';
        $config = [
            "restUrl" => esc_url_raw( rest_url( 'gesimatic-static-forms/v1/user-register' ) ),
            "nonce" => wp_create_nonce( 'wp_rest' ),
            "warningLabel" => __('Registering user... please wait.','gesimatic-static-forms'),
            "successLabel" => __('Registration complete. Check your email to set your password.', 'gesimatic-static-forms'),
            "errorLabel" => __('Registration could not be completed. Please try again.', 'gesimatic-static-forms'),
        ];
        $dataload = json_encode(
            [
                'post_id' => $post->ID,
                'form_id' => $atts['formId'],
                'trap_time' => time(),
            ]
        );

        ob_start();
        ?>
        <form 
            id="<?php echo $atts['formId']; ?>" 
            class="wp-block-gesimatic-static-forms-user-register"
            <?php if ($background_style !== '') : ?>
                style="<?php echo esc_attr($background_style); ?>"
            <?php endif; ?>
            data-config="<?php echo esc_attr(wp_json_encode($config)); ?>"
        >
            <?php if($atts['showTitle'] == true) { ?>
                <h2 class='gesimatic-form__title'><?php echo $atts['title']; ?></h2>
            <?php } ?> 
            <label class='gesimatic-form__label'><?php echo $atts['nameLabel']; ?></label>
            <input 
                type="text" 
                class='gesimatic-form__input' 
                name="user_name" 
                style="border-color:<?php echo $atts['elementsColor']; ?>"
                pattern="[a-zA-Z0-9.@_\s\-]{4,}"
                title="<?php echo __('The name must be at least 4 characters long and can only contain letters, numbers, periods, hyphens, or spaces.','gesimatic-static-forms'); ?>"
                required
            >
            <label class='gesimatic-form__label'><?php echo $atts['emailLabel']; ?></label>
            <input 
                type="email" 
                class='gesimatic-form__input' 
                name="user_email"
                required 
                style="border-color:<?php echo $atts['elementsColor']; ?>"
            >
            <input type="text" name="gesimatic_website" style="display:none">
            <input type="hidden" name="gesimatic_dataload" value="<?php echo esc_attr($dataload); ?>">            
            <input type="hidden" name="gesimatic_signature" value="<?php echo esc_attr(hash_hmac('sha256',$dataload,AUTH_KEY)); ?>">
            <div data-gesimatic="alert" class="gesimatic-alert display-none" role="status" aria-atomic="true"></div>
            <button type="submit" class='gesimatic-form__button' style="background-color:<?php echo $atts['elementsColor']; ?>"><?php echo $atts['buttonLabel']; ?></button>
        </form>
        <?php
        $output = ob_get_contents();
        ob_end_clean();

         return $output;
    }

}
