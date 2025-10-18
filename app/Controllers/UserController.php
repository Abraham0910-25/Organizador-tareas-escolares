<?php

namespace App\Controllers;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function register()
    {
        return view('register');
    }
public function store()
{
    $userModel = new \App\Models\UserModel();

    $data = [
        'name'        => $this->request->getPost('name'),
        'email'       => $this->request->getPost('email'),
        'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'active'      => 1,
        'administrator' => 0,
    ];

    $userModel->insert($data);

    return redirect()->to('/users/login')->with('success', 'Usuario registrado cor');
}
	public function login()
{
	return view('users/login');
}
public function authenticate()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    if (empty($email) || empty($password)) {
        return redirect()->back()->with('error', 'Por favor, complete todos los campos'); 
    }

    $userModel = new \App\Models\UserModel();

    try {
        $user = $userModel->where('email', $email)->first();
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error en la base de datos.');
    }

    if ($user && password_verify($password, $user['password'])) {
        if (!$user['active']) {
            return redirect()->back()->with('error', 'Tu cuenta está inactiva.');
        }

        session()->set([
            'user_id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
	    'created_at' => $user['created_at'],	
            'administrator' => $user['administrator'],
            'isLoggedIn' => true,
        ]);

        session()->regenerate();

        return redirect()->to('/dashboard');
    } else {
        return redirect()->back()->with('error', 'Credenciales inválidas.');
    }
}
public function dashboard()
{
        return view('dashboard');
}
public function profile()
{
    return view('profile');
}
public function logout()
{
    session()->destroy();
    return redirect()->to('/users/login')->with('success', 'Sesión cerrada correctamente');
}
public function list()
{
    if (!session('administrator')) {
        return redirect()->to('/dashboard');
    }

    $userModel = new \App\Models\UserModel();
    $users = $userModel->findAll();

    return view('users/list', ['users' => $users]);
}
public function view($id)
{
    if (!session('administrator')) {
        return redirect()->to('/dashboard');
    }

    $userModel = new \App\Models\UserModel();
    $user = $userModel->find($id);

    return view('users/view', ['user' => $user]);
}
public function promote($id)
{
    if (!session('administrator')) {
        return redirect()->to('/dashboard');
    }

    $userModel = new \App\Models\UserModel();
    $userModel->update($id, ['administrator' => 1]);

    return redirect()->to('/users')->with('success', 'Usuario promovido a administrador');
}
}

