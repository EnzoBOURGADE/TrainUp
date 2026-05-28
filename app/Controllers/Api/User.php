<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class User extends ResourceController
{
    protected $modelName = 'App\Models\UserModel';
    protected $format    = 'json';


    public function index()
    {
        try {
            $users = $this->model->findAll();
            return $this->respond($users);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function show($id = null)
    {
        try {
            $user = $this->model->find($id);
            if (!$user) {
                return $this->failNotFound("Utilisateur introuvable");
            }

            helper('token');
            $token = generateToken($id);

            return $this->respond([
                'user'  => $user,
                'token' => $token
            ]);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function create()
    {
        $data = $this->request->getPost();
        try {
            if (!$this->model->insert($data)) {
                return $this->failValidationErrors($this->model->errors());
            }
            $id = $this->model->getInsertID();
            return $this->respondCreated(['id' => $id, 'message' => 'Utilisateur créé']);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function update($id = null)
    {
        $data = $this->request->getRawInput();
        try {
            if (!$this->model->update($id, $data)) {
                return $this->failValidationErrors($this->model->errors());
            }
            return $this->respond(['message' => "Utilisateur mis à jour"]);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function delete($id = null)
    {
        try {
            if (!$this->model->find($id)) {
                return $this->failNotFound("Utilisateur introuvable");
            }
            $this->model->delete($id);
            return $this->respondDeleted(['message' => "Utilisateur supprimé"]);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }
}