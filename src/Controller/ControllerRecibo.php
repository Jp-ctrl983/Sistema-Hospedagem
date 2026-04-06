<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Dompdf\Dompdf;
use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use League\Plates\Engine;
use Nyholm\Psr7\Response;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerRecibo implements RequestHandlerInterface
{
    public function __construct(
        private HospedesRepository $hospedesRepository,
        private Engine $engine
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams();

        $dadosHospede = $this->hospedesRepository->procuraHospede((int)$query['id']);

        $data = date('d/m/Y');

        if ($_SERVER['PATH_INFO'] == '/recibo') {
            return new Response(
                200,
                body: $this->engine->render(
                    'recibo',
                    ['dadosHospede' => $dadosHospede, 'data' => $data]
                )
            );
        }

        return new Response(200, body: $this->engine->render(
            'recibo_cliente',
            ['dadosHospede' => $dadosHospede, 'data' => $data]
        ));
    }
}