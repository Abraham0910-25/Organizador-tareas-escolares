<?php
namespace App\Controllers;
use App\Models\TaskModel;

class TaskController extends BaseController
{
	public function index()
{
		$model = new TaskModel();
		$data['tasks'] = $model->findAll();		
		return view('tasks/index', $data);
}
public function crear()
{
    return view('tareas/create');
}

public function guardar()
{
	$rules = [
    'description' => 'required|min_length[3]|max_length[255]'
];

if (!$this->validate($rules)) {
    return view('tareas/create', [
        'validation' => $this->validator
    ]);
}
    $model = new \App\Models\TaskModel();

    $model->insert([
        'description' => $this->request->getPost('description'),
        'user_id'     => 1,
        'created_at'  => date('Y-m-d H:i:s'),
        'updated_at'  => date('Y-m-d H:i:s'),
    ]);

    return redirect()->to('/tareas');
}
public function edit($id)
{
    $model = new \App\Models\TaskModel();
    $task = $model->find($id);
if (!$task){
	return redirect()->to('/tareas')->with('error', 'tarea no encontrada');
}

    return view('tasks/edit', ['task' => $task]);
}
public function update($id)
{
    $rules = [
        'description' => 'required|min_length[3]|max_length[255]'
    ];

    if (!$this->validate($rules)) {
        $model = new \App\Models\TaskModel();
        $task = $model->find($id);
        return view('tasks/edit', [
            'task' => $task,
            'validation' => $this->validator
        ]);
    }

    $model = new \App\Models\TaskModel();
    $model->update($id, [
        'description' => $this->request->getPost('description'),
        'updated_at'  => date('Y-m-d H:i:s')
    ]);

    return redirect()->to('/tareas');
}
public function delete($id)
{
    $model = new \App\Models\TaskModel();
    $task = $model->find($id);
if (!$task){
       return redirect()->to('/tareas')->with('error', 'tarea no encontrada');
}
    $model->delete($id);	
       return redirect()->to('/tareas')->with('success','tarea eliminada');

}
public function show($id)
{
    $model = new \App\Models\TaskModel();
    $task = $model->find($id);
if (!$task){
        return redirect()->to('/tareas')->with('error', 'tarea no encontrada');
}
	 return view('tasks/show', ['task' => $task]);
}
public function search()
{
    $query = $this->request->getGet('q'); 
    $model = new \App\Models\TaskModel();

    $tasks = $model->like('description', $query)->findAll();

    return view('tasks/index', [
        'tasks' => $tasks,
        'query' => $query
    ]);
}
public function welcome()
{
    return view('welcome');
}
}
