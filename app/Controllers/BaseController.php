<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * Instance of the main Session object.
     * @var \CodeIgniter\Session\Session
     */
    protected $session; // Pre-declare for PHP 8.2 compatibility

    /**
     * Helpers that will be automatically loaded on object instantiation.
     * @var array
     */
    protected $helpers = ['form', 'url', 'html']; // Added 'url' for base_url()

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do not edit this line
        parent::initController($request, $response, $logger);

        // Preload the session service so it's always ready
        $this->session = \Config\Services::session();
    }
}