<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

class CategoriesController extends AppController
{
    public function index()
    {
        $categoriesTable = $this->fetchTable('Categories');

        $categories = $categoriesTable->find()->all();

        $this->set(compact('categories'));

        $this->viewBuilder()->setLayout('admin');
    }

    public function add()
    {
        $categoriesTable = $this->fetchTable('Categories');

        $category = $categoriesTable->newEmptyEntity();

        if ($this->request->is('post')) {
            $category = $categoriesTable->newEntity($this->request->getData());

            if ($categoriesTable->save($category)) {
                $this->Flash->success('The category has been saved.');

                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error('The category could not be saved. Please, try again.');
        }

        $this->set(compact('category'));

        $this->viewBuilder()->setLayout('admin');
    }
}