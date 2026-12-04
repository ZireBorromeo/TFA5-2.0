<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    public function index()
    {
        $users = [
            ['username' => 'admin_01', 'name' => 'Nora Sterling', 'role' => 'Admin'],
            ['username' => 'cashier_01', 'name' => 'Liam Navarro', 'role' => 'Cashier'],
            ['username' => 'cashier_02', 'name' => 'Sofia Bautista', 'role' => 'Cashier'],
            ['username' => 'inv_01', 'name' => 'Marco Villanueva', 'role' => 'Inventory'],
            ['username' => 'sup_01', 'name' => 'Hannah Lim', 'role' => 'Supervisor'],
        ];

        return view('users', compact('users'));
    }
}
