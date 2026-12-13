<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        // Query + Pencarian
        $students = Student::when($search, function ($query, $search) {
            return $query->where('nama', 'like', "%{$search}%")
                         ->orWhere('nrp', 'like', "%{$search}%")
                         ->orWhere('prodi', 'like', "%{$search}%");
        })->latest()->get();

        // Statistik Real-Time
        $stats = [
            'total'     => Student::count(),
            'laki'      => Student::where('jenis_kelamin', 'Laki-laki')->count(),
            'perempuan' => Student::where('jenis_kelamin', 'Perempuan')->count(),
            'rata_ipk'  => round(Student::avg('ipk') ?? 0, 2),
        ];

        return view('students.index', compact('students', 'stats', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nrp'           => 'required|unique:students,nrp',
            'nama'          => 'required',
            'prodi'         => 'required',
            'jenis_kelamin' => 'required',
            'ipk'           => 'required|numeric|min:0|max:4',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nrp'           => 'required|unique:students,nrp,' . $student->id,
            'nama'          => 'required',
            'prodi'         => 'required',
            'jenis_kelamin' => 'required',
            'ipk'           => 'required|numeric|min:0|max:4',
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil diubah!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}