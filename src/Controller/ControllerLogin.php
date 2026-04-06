<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;


class ControllerLogin implements RequestHandlerInterface
{
    public function __construct(
        private Engine $engine
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        if (array_key_exists('id', $_SESSION) && $_SESSION['user_logado'] == true) {
            return new Response(302, [
                'Location:' => '/'
            ]);
        }

        return new Response(200, body: $this->engine
            ->render(
                'login'
            ));
    }
}