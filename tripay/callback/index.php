<?php

// Simple Tripay callback handler
// This file receives callbacks from Tripay payment gateway

require_once '../../vendor/autoload.php'; // Adjust path as needed

use Illuminate\Http\Request;
use App\Http\Controllers\PaymentController;

// Create Laravel request from PHP globals
$request = Request::createFromGlobals();

// Instantiate controller and call the method
$controller = new PaymentController();
$response = $controller->tripayCallback($request);

// Return the response
http_response_code($response->getStatusCode());
echo $response->getContent();
