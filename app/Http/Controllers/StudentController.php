<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function showAll()
    {
        $users = Student::all();
        return view('list', [
            'users' => $users
        ]);
    }

    public function index($id)
    {
        $user = Student::find($id);

        if (!$user) {
            return view('list', [
                'users' => [],
                'error' => 'Student with ID ' . $id . ' not found'
            ]);
        }

        return view('list', [
            'users' => [$user]
        ]);
    }
}
