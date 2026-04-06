<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Controller;

use Joaopedro\SistemaHospedagem\Helper\FlashMsg;
use Joaopedro\SistemaHospedagem\Helper\Response302;
use Joaopedro\SistemaHospedagem\Repository\UsersRepository;
use PDOException;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ControllerFormLogin implements RequestHandlerInterface
{
    use Response302;
    use FlashMsg;

    public function __construct(
        private UsersRepository $usersRepository
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $body = $request->getParsedBody();

        $senha = filter_var($body['senha'], FILTER_VALIDATE_INT);
        $email = filter_var($body['email'], FILTER_VALIDATE_EMAIL);

        if (empty($senha) || empty($senha)) {
            $this->addMsgErro("Dados invalidos");
            return $this->ResponseLogin();
        }

        try {
            $user = $this->usersRepository->verifyUser($email);
        } catch (PDOException $err) {
            $this->addMsgErro("Dados invalidos");
            return $this->ResponseLogin();
        }

        $hash = password_verify((string)$senha, $user['password'] ?? "");
        $id = $user['id'];

        if (!$hash) {
            $this->addMsgErro("Dados invalidos");
            return $this->ResponseLogin();
        }

        $_SESSION['user_logado'] = true;
        $_SESSION['id'] = $id;

        $this->addMsg("Bem-vindo de volta!");
        return $this->ResponseStandard();
    }
}