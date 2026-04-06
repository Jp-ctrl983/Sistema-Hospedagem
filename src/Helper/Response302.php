<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Helper;

use Nyholm\Psr7\Response;
use Psr\Http\Message\ResponseInterface;

trait Response302
{
    private function ResponseStandard(): ResponseInterface
    {
        return new Response(302, [
            'Location' => '/'
        ]);
    }

    private function ResponseLogin(): ResponseInterface
    {
        return new Response(302, [
            'Location' => '/login'
        ]);
    }

    private function ResponseTable(): ResponseInterface
    {
        return new Response(302, [
            'Location' => '/tabela'
        ]);
    }
}