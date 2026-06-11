<?php

namespace TicketManagement\Exceptions;

class TicketNotFoundException extends \RuntimeException
{
    public function __construct($message = '', $code = 404, \Throwable $previous = null)
    {
        if (empty($message)) {
            $message = __('Ticket not found.', 'ticket-management');
        }
        parent::__construct($message, $code, $previous);
    }
}
