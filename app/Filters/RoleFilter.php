<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Requires a logged-in user with one of the given roles, e.g. 'role:admin'.
 * The role is read from the session, which is set from the database at login.
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('user_id')) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($arguments !== null && ! in_array($session->get('role'), $arguments, true)) {
            $home = $session->get('role') === 'admin' ? 'admin' : 'kantin';

            return redirect()->to($home)->with('error', 'Anda tidak punya akses ke halaman itu.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
