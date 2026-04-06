<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Helper;

use Throwable;

trait FlashMsg
{
    private function addMsg(string $msg): void
    {
        $_SESSION['mensagem'] = $msg;
    }

    private function addMsgErro(string $msg): void
    {
        $_SESSION['mensagem_erro'] = $msg;
    }
}