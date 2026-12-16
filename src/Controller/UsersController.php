<?php

declare(strict_types=1);

namespace App\Controller;

class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['login']);
    }

    public function login()
    
    {

        $this->viewBuilder()->setLayout('login');


        $result = $this->Authentication->getResult();

        if ($result->isValid()) {
            $target = $this->Authentication->getLoginRedirect() ?? '/admin/dashboard';

            return $this->redirect($target);
        }

        if ($this->request->is('post')) {
            $this->Flash->error('Invalid username or password.');
        }
    }

    public function logout()
    {
        $this->request->allowMethod(['post']);

        $this->Authentication->logout();

        return $this->redirect(['action' => 'login']);
    }
}
