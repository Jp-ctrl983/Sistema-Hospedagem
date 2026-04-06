<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Helper\FlashMsg;
use Joaopedro\SistemaHospedagem\Helper\Response302;
use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use Nyholm\Psr7\Response;
use PDOException;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerRemove implements RequestHandlerInterface
{
    use FlashMsg;
    use Response302;

    public function __construct(
        private HospedesRepository $hospedesRepository
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams();

        try {
            $this->hospedesRepository->remove((int)$query['id']);

        } catch (PDOException $err) {
            $this->addMsgErro("Hospede não excluido");
            return $this->ResponseTable();
        }

        $this->addMsg("Hospede excluido");
        return $this->ResponseTable();
    }
}