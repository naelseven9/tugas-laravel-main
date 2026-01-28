<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;

class AdminTeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('subject');

        // SEARCH
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('subject', function ($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
        }

        $teachers = $query->paginate(2)->withQueryString();
        $subjects = Subject::all();

        return view('Admin.teacher.teacher', [
            'title' => 'Teacher List',
            'teachers' => $teachers,
            'subjects' => $subjects
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'subject_name' => 'required',
            'subject_description' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $subject = Subject::create([
            'name' => $request->subject_name,
            'description' => $request->subject_description,
        ]);

        Teacher::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
            'subject_id' => $subject->id,
        ]);

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Teacher dan Subject berhasil ditambahkan!');
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required',
            'subject_name' => 'required',
            'subject_description' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $teacher->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        $teacher->subject->update([
            'name' => $request->subject_name,
            'description' => $request->subject_description,
        ]);

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Teacher & Subject berhasil diperbarui!');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('admin.teacher.index')
            ->with('success', 'Teacher berhasil dihapus!');
    }
}
