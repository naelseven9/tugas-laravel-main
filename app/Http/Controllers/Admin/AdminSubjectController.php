<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class AdminSubjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $subject = Subject::whereHas('teachers') // subject tanpa guru tidak tampil
            ->with('teachers')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('teachers', function ($teacherQuery) use ($search) {
                          $teacherQuery->where('name', 'like', "%{$search}%");
                      });
                });
            })
            ->paginate(2)
            ->withQueryString();

        return view('components.admin.subject', [
            'title' => 'Data Mata Pelajaran (Admin)',
            'subject' => $subject
        ]);
    }
}
