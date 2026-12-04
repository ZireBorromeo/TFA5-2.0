<?php

namespace App\Http\Controllers;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = [
            ['name' => 'Alex Rivera', 'email' => 'alex.rivera@example.com', 'phone' => '0917-111-0001'],
            ['name' => 'Bianca Santos', 'email' => 'bianca.santos@example.com', 'phone' => '0917-111-0002'],
            ['name' => 'Carlos Mendoza', 'email' => 'carlos.mendoza@example.com', 'phone' => '0917-111-0003'],
            ['name' => 'Diana Cruz', 'email' => 'diana.cruz@example.com', 'phone' => '0917-111-0004'],
            ['name' => 'Ethan Reyes', 'email' => 'ethan.reyes@example.com', 'phone' => '0917-111-0005'],
        ];

        return view('customers', compact('customers'));
    }
}
