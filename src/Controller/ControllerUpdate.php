<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Helper\FlashMsg;
use Joaopedro\SistemaHospedagem\Helper\Response302;
use Joaopedro\SistemaHospedagem\Model\Hospede;
use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use Nyholm\Psr7\Response;
use PDOException;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;
use RuntimeException;

class ControllerUpdate implements RequestHandlerInterface
{
    use Response302;
    use FlashMsg;

    public function __construct(
        private HospedesRepository $hospedesRepository
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $query = $request->getQueryParams();
        $body = $request->getParsedBody();
        $id = filter_var($query['id'], FILTER_VALIDATE_INT);

        if (empty($id)) {
            $this->ResponseStandard();
        }

        $nome = $body['nome'];
        $cpf = $body['cpf'];
        $telefone = $body['telefone'];
        $entrada = $body['entrada'];
        $saida = $body['saida'];
        $quarto = filter_var($body['quarto'], FILTER_VALIDATE_INT);
        $pessoas = $body['pessoas'];
        $valor = $body['valor'];

        if (empty($nome) || empty($cpf) || empty($telefone) || empty($entrada) || empty($saida) || empty($quarto) || empty($pessoas) || empty($valor)) {
            $this->ResponseStandard();
        }

        $id_session = $_SESSION['id'];

        try {
            $hospedes = new Hospede(
                $nome,
                $cpf,
                $telefone,
                (string)$quarto,
                $entrada,
                $saida,
                $pessoas,
                $valor,
                (int)$id_session,
                (int)$id
            );

            $this->hospedesRepository->saveHospedes($hospedes);
            $this->addMsg("Atualização concluida com sucesso");
        } catch (PDOException | RuntimeException $err) {
            $this->addMsgErro("Verifique os dados de atualização");
            return new Response(302, [
                'Location' => "/update?id=$id"
            ]);
        }

        return $this->ResponseStandard();
    }
}
