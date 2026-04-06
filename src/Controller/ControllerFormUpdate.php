<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerFormUpdate implements RequestHandlerInterface
{
    public function __construct(
        private HospedesRepository $hospedesRepository,
        private Engine $engine
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams();

        $id = filter_var($query['id'], FILTER_VALIDATE_INT);
        $id ?? null;

        $clientes = null;
        if ($id !== false && $id !== null) {
            $clientes = $this->hospedesRepository->procuraHospede((int)$id);
        }

        return new Response(
            200, body: $this->engine->render(
                'atualiza',
                ['clientes' => $clientes]
            )
        );

    }
}