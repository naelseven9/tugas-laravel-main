<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class AdminClassroomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $classroom = Classroom::with('students')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhereHas('students', function ($studentQuery) use ($search) {
                          $studentQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('Admin.classroom.classroom', [
            'title' => 'Classroom List',
            'classroom' => $classroom
        ]);
    }

    public function create()
    {
        return view('Admin.classroom.create', [
            'title' => 'Add Classroom'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Classroom::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.classroom.index')
            ->with('success', 'Classroom berhasil ditambahkan!');
    }
}
