<?php

namespace TicketManagement\Services;

class NotificationService
{
    public function notifyTicketCreated($ticket)
    {
        $this->logNotification('ticket_created', $ticket);
    }

    public function notifyTicketReply($ticket, $userId)
    {
        $this->logNotification('ticket_reply', $ticket, ['replier_id' => $userId]);
    }

    public function notifyTicketAssigned($ticket, $agentId)
    {
        $agent = get_userdata($agentId);
        if ($agent) {
            $subject = sprintf(__('New ticket assigned: #%s', 'ticket-management'), $ticket->ticket_key);
            $message = sprintf(
                __('Ticket %s has been assigned to you.%s%s', 'ticket-management'),
                $ticket->ticket_key,
                "\n\n",
                wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $ticket->post_id)), 50)
            );
            wp_mail($agent->user_email, $subject, $message);
        }
    }

    public function notifyStatusChanged($ticket, $oldStatus, $newStatus)
    {
        $this->logNotification('status_changed', $ticket, [
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
        ]);
    }

    public function sendCustomerNotification($ticket, $subject, $message)
    {
        $customer = get_userdata($ticket->post_author);
        if ($customer) {
            wp_mail($customer->user_email, $subject, $message);
        }
    }

    private function logNotification($type, $ticket, $extra = [])
    {
        do_action('tm_notification', $type, $ticket, $extra);
    }
}
