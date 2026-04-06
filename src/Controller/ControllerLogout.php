<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Helper\Response302;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerLogout implements RequestHandlerInterface
{
    use Response302;

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        session_destroy();
        return $this->ResponseLogin();
    }
}