<?php
namespace App\Models;
use CodeIgniter\Model;

class TaskModel extends Model
{
	protected $table = 'tasks';
	protected $primaryKey = 'id';
	protected $allowedFields = ['description', 'user_id', 'created_at', 'updated_at', 'deleted_at'];
	protected $useTimestamps = true;
	protected $useSoftDelets = true;
	protected $returnType = 'array';
	protected $validationRules = ['description' => 'required|min_length[3]|max_length[255]'];
}
