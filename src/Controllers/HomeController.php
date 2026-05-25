<?php
namespace App\Controllers;

use Symfony\Component\HttpFoundation\Response;

class HomeController
{
    public function index(): Response
    {
        return new Response('<h1>Hello world!</h1>');
    }
}