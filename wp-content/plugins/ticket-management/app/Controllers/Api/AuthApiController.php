<?php

namespace TicketManagement\Controllers\Api;

use WP_REST_Request;
use WP_REST_Response;
use WP_Error;

class AuthApiController
{
    public function me(WP_REST_Request $request)
    {
        if (!is_user_logged_in()) {
            return new WP_Error('unauthorized', __('Not logged in.', 'ticket-management'), ['status' => 401]);
        }

        $user = wp_get_current_user();

        $agentRepo = new \TicketManagement\Repositories\AgentRepository();
        $agent = $agentRepo->findById($user->ID);

        return new WP_REST_Response([
            'id' => $user->ID,
            'display_name' => $user->display_name,
            'email' => $user->user_email,
            'roles' => $user->roles,
            'capabilities' => array_keys(array_filter($user->allcaps)),
            'agent' => $agent,
        ], 200);
    }
}
