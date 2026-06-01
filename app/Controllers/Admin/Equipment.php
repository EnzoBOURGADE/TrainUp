<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EquipmentCategoryModel;
use App\Models\EquipmentModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Equipment extends BaseController
{
    protected $model;
    protected $model2;

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */

    public function __construct()
    {
        $this->model = new EquipmentModel();
        $this->model2 = new EquipmentCategoryModel();
    }

    /**
     * @return string
     */
    public function index()
    {
        return $this->view('/admin/equipment/index');
    }

    /**
     * @return \CodeIgniter\HTTP\RedirectResponse
     * @throws \ReflectionException
     */
    public function save()
    {
        $data = $this->request->getPost();
        if ($this->model->save($data)) {
            if (isset($data['id'])) {
                $this->success('Equipement bien modifié');
            } else {
                $this->success('Equipement bien ajouté');
            }
        } else {
            foreach ($this->model->errors() as $error) {
                $this->error($error);
            }
        }
        return $this->redirect('admin/difficulty/');
    }


    /**
     * Controller d'accès a page de création ou d'édition
     * @param $id
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function createOrEdit($id = "new") {
        helper('form');
        $equipement = $this->model->find($id);
        $categories = $this->model2->findAll();
        if($id == "new"){
            return $this->view('/admin/equipment/form',[
                'equipement' => $equipement,
                'catégories' => $categories
            ]);
        }
        if (!$equipement) {
            $this->error('Equipement introuvable');
            return $this->redirect('admin/equipement');
        }
        return $this->view('/admin/equipement/form', [
            'equipement' => $equipement,
            'catégories' => $categories
        ]);
    }

    public function delete()
    {
        $id = $this->request->getPost('id');

        if ($id) {
            $this->model->delete($id);
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Equipement supprimé avec succès'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant'
            ]);
        }
    }
}
