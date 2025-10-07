<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class Dashboard extends Controller
{
    public function index()
    {
        return response()->json([
            'title' => 'Admin Dashboard',
            'stats' => [
                'users' => 120,
                'sales' => 85,
                'profit' => 43000000
            ]
        ]);
    }

    public function users()
    {
        return response()->json([
            'users' => [
                ['id' => 1, 'name' => 'Eko Syamsudin', 'role' => 'Admin'],
                ['id' => 2, 'name' => 'Pebryan Ibrahim', 'role' => 'Developer'],
                ['id' => 3, 'name' => 'Andi', 'role' => 'Support']
            ]
        ]);
    }
}
