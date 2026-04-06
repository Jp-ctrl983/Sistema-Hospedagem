<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use League\Plates\Engine as PlatesEngine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerTabela implements RequestHandlerInterface
{
    public function __construct(
        private HospedesRepository $hospedesRepository,
        private PlatesEngine $engine
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams();

        $id = filter_var($query['id'] ?? null, FILTER_VALIDATE_INT);

        $clientes = null;
        if ($id !== null && $id !== false) {
            $clientes = $this->hospedesRepository->procuraHospede($id);
        }

        $hospedesCadastrados = $this->hospedesRepository->allHospedes();

        return new Response(200, body: $this->engine->render(
            'tabela',
            [
                'hospedesCadastrados' => $hospedesCadastrados,
                'clientes' => $clientes
            ]
        ));
    }
}