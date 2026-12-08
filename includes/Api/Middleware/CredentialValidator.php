<?php

namespace GesimaticStaticForms\Api\Middleware;

class CredentialValidator {

    /** @return true|\WP_Error */
    public static function validate($username, $email) {

        if (empty($username) || empty($email)) {
            return new \WP_Error('gesimatic_missing_credentials', __('A username and email address are required.', 'gesimatic-static-forms'));
        }

        if (!is_email($email)) {
            return new \WP_Error('gesimatic_invalid_email', __('The email address is invalid.', 'gesimatic-static-forms'));
        }

        if (username_exists($username)) {
            return new \WP_Error('existing_user_login', __('The username is already registered.', 'gesimatic-static-forms'));
        }

        if (email_exists($email)) {
            return new \WP_Error('existing_user_email', __('The email address is already registered.', 'gesimatic-static-forms'));
        }

        return true;
    }
}
