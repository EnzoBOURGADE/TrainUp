<?php

namespace App\Models;

use CodeIgniter\Model;

class EquipmentModel extends Model
{
    protected $table            = 'equipment';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'name', 'description', 'id_equipment_category'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => ['equipment.id', 'equipment.name','equipment.description', 'equipment_category.name'],
            'joins' => [
                [
                    'table' => 'equipment_category',
                    'condition' => 'equipment.id_equipment_category = equipment_category.id',
                    'type' => 'left'
                ]
            ],
            'select' => 'equipment.*, equipment_category.name as name_cat,
            (
                (SELECT COUNT(*) FROM exercices WHERE exercices.equipement = equipment.id)
            ) AS count_usage',
            'with_deleted' => false,
        ];
    }
}
