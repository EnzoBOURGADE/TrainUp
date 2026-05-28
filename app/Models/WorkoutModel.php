<?php

namespace App\Models;

use App\Traits\DataTableTrait;
use App\Traits\Select2Searchable;
use CodeIgniter\Model;

class WorkoutModel extends Model
{
    use Select2Searchable;
    use DataTableTrait;

    protected $table            = 'workout';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ["id_exercices", "id_program", "date", "rest_time", "order"];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';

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

    public function FindWorkoutById($id)
    {
        return $this
            ->select('date, COUNT(*) as total_exercices')
            ->where('id_program', $id)
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->findAll();
    }

    public function findWorkout($idProgram, $dateWorkout) {
        return $this->where('id_program', $idProgram)
            ->where('date', $dateWorkout)
            ->first();
    }



    protected function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => [
                'exercices.name',
                'program.name',
                'workout.date',
                'workout.rest_time',
                'workout.order'
            ],
            'joins' => [
                [
                    'table' => 'exercices',
                    'condition' => 'exercices.id = workout.id_exercices',
                    'type' => 'left'
                ],
                [
                    'table' => 'program',
                    'condition' => 'program.id = workout.id_program',
                    'type' => 'left'
                ],
            ],
            'select' => '
            workout.date,
            workout.id_program,
            exercices.name AS name_exercice,
            program.name AS name_program,
            COUNT(*) AS count_usage
        ',
            'group_by' => 'workout.date, workout.id_program, exercices.name, program.name',
            'with_deleted' => false,
        ];
    }

    public function deleteWorkout($idProgram, $dateWorkout)
    {
        $this->where('id_program', $idProgram)
            ->where('date', $dateWorkout)
            ->delete();
        return $this->db->affectedRows() > 0;
    }
}
