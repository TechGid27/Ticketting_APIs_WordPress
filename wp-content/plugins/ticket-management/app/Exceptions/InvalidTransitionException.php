<?php

namespace TicketManagement\Exceptions;

class InvalidTransitionException extends \RuntimeException
{
    public function __construct($message = '', $code = 400, \Throwable $previous = null)
    {
        if (empty($message)) {
            $message = __('Invalid status transition.', 'ticket-management');
        }
        parent::__construct($message, $code, $previous);
    }
}
