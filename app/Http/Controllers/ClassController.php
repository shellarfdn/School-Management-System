<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classes;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;

class ClassController extends Controller
{
    public function index()
    {
        $classes = Classes::where('archived', 0)->get();
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        return view('classes.add');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Validasi
        $request->validate([
            'class_name' => 'required|string|max:255|unique:tbl_classes,class_name',
        ]);

        //Buat Kelas
        Classes::create([
            'class_name' => $request->class_name,
            'archived'      => 0
        ]);

        return redirect()->route('classes.index')->with('success','Class created successfully.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        $class = Classes::findOrFail($id);
        return view('classes.edit', compact('class'));
    }


    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }

        //Mencari Kelas
        $class = Classes::findOrFail($id);

        //Validasi
        $request->validate([
            'class_name' => 'required|string|max:255|unique:tbl_classes,class_name,' . $id,
        ]);

        //Update
        $class->update([
            'class_name' => $request->class_name,
        ]);

        return redirect()->route('classes.index')->with('success','Class updated successfully.');

    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
        abort(403);
        }
        
        //Mencari Kelas
        $class = Classes::findOrFail($id);

        $used = Student::where('class_id', $id)
        ->where('archived', 0)
        ->exists();

        if ($used) {
            return redirect()->back()
            ->with('error', 'Class is still being used by students!');
        
        }

        $class->update([
            'archived' => 1
        ]);

        return redirect()->route('classes.index')->with('success','Class deleted successfully.');
    }

    public function show($id)
    {
        abort(404);
    }


    public function exportPdf()
    {
        $classes = Classes::where('archived', 0)->get();

        $pdf = Pdf::loadView('classes.pdf', compact('classes'));
        return $pdf->stream('data-kelas.pdf');
    }
}
