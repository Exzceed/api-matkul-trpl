<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiAuthFilter implements FilterInterface
{
    private string $validToken = 'SIAKAD-TRPL-2026';

    public function before(RequestInterface $request, $arguments = null)
    {
        // Izinkan preflight CORS browser
        if (strtolower($request->getMethod()) === 'options') {
            return;
        }

        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader) || !preg_match('/Bearer\s+(\S+)/i', $authHeader, $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token Bearer tidak ditemukan.'
                ]);
        }

        if ($matches[1] !== $this->validToken) {
            return service('response')
                ->setStatusCode(403)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token Bearer tidak valid.'
                ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}