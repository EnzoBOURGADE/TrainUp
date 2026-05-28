<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Friends extends ResourceController
{
    protected $modelName = 'App\Models\FriendsModel';
    protected $format    = 'json';


    public function index()
    {
        try {
            $friends = $this->model->findAll();
            return $this->respond($friends);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function show($id = null)
    {
        try {
            $friend = $this->model->find($id);
            if (!$friend) {
                return $this->failNotFound("Amitiée introuvable");
            }
            return $this->respond(['friend' => $friend]);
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
            return $this->respondCreated(['id' => $id, 'message' => 'Amitiée créée']);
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
            return $this->respond(['message' => "Amitiée mise à jour"]);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function delete($id1 = null, $id2 = null)
    {
        try {
            $friendship = $this->model
                ->groupStart()
                ->where('id_user_1', $id1)
                ->where('id_user_2', $id2)
                ->groupEnd()
                ->orGroupStart()
                ->where('id_user_1', $id2)
                ->where('id_user_2', $id1)
                ->groupEnd()
                ->first();
            if (!$friendship) {
                return $this->failNotFound("Amitié introuvable");
            }
            $this->model->delete($friendship['id']);
            return $this->respondDeleted([
                'message' => "Amitié supprimée"
            ]);
        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }


    public function getFriendsByUser($id = null)
    {
        try {
            $friends = $this->model
                ->groupStart()
                ->where('id_user_1', $id)
                ->orWhere('id_user_2', $id)
                ->groupEnd()
                ->findAll();
            return $this->respond($friends);

        } catch (\Exception $e) {
            return $this->failServerError($e->getMessage());
        }
    }
}