<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerMeio implements RequestHandlerInterface
{
    public function __construct(
        private HospedesRepository $hospedesRepository,
        private Engine $engine
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $hospedes = $this->hospedesRepository->allHospedes();

        return new Response(
            200,
            body: $this->engine
                ->render(
                    'meio',
                    ['hospedes' => $hospedes]
                )
        );
    }
}