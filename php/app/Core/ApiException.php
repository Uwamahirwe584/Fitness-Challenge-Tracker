<?php

class ApiException extends RuntimeException
{
    public function __construct(
        public int $status,
        public string $errorCode,
        string $message,
        public ?array $details = null
    ) {
        parent::__construct($message);
    }
}
