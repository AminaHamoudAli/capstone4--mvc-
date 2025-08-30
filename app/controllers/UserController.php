<?php
class UserController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        $users = (new User())->all();
        return $this->view('users/index', ['users' => $users]);
    }
}
