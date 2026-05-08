<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teacher;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;


class SubjectController extends Controller
{
    public function index()
    {
        
        $subjects = Subject::where('archived', 0)->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        return view('subjects.add');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Validasi
        $request->validate([
            'subject_code' => 'required|string|max:6|unique:tbl_subjects,subject_code',
            'subject_name' => 'required|string|max:255',
        ]);

        //Buat Subject
        Subject::create([
            'subject_code'  =>$request->subject_code,
            'subject_name' => $request->subject_name,
            'archived'      => 0
        ]);

        return redirect()->route('subjects.index')->with('success','Subject created successfully.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $subject = Subject::findOrFail($id);
        return view('subjects.edit', compact('subject'));
    }


    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Mencari Subject
        $subject = Subject::findOrFail($id);

        //Validasi
        $request->validate([
            'subject_code'    => 'required|string|max:6|unique:tbl_subjects,subject_code,' . $id,
            'subject_name'    => 'required|string|max:255',
        ]);

        //Update
        $subject->update([
            'subject_code'  =>$request->subject_code,
            'subject_name' => $request->subject_name,
        ]);

        return redirect()->route('subjects.index')->with('success','Subject updated successfully.');

    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }
        
        //Mencari Subject
        $subject = Subject::findOrFail($id);

        $used = Teacher::where('subject_id', $id)
        ->where('archived', 0)
        ->exists();

        if ($used) {
            return redirect()->back()
            ->with('error', 'Subject is still being used by teachers!');
        
        }

        $subject->update([
            'archived' => 1
        ]);

        return redirect()->route('subjects.index')->with('success','Subject deleted successfully.');
    }

    public function show($id)
    {
        abort(404);
    }


    public function exportPdf()
    {
        $subjects = Subject::where('archived', 0)->get();

        $pdf = Pdf::loadView('subjects.pdf', compact('subjects'));
        return $pdf->stream('data-subject.pdf');
    }
    
}
