<?php

namespace App\Http\Controllers;
use App\models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $student = Student::all();
        return view("student.index", ['students' => $student]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("student.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            "nim" => 'required|unique:students,nim',
            'nama' => 'required',
            'email' => 'required|email',
            'prodi' => 'required'
        ],[
            'nim.required' => 'nim harus di isi',
            'nim.unique' => 'nim sudah digunakan.',
            'nama.rquired' => 'nama harus di isi',
            'email.required' => 'email harus di isi',
            'email.email' => 'format email tidak valid',
            'prodi.required' => 'program studi harus diisi'
        ]);
        $students = New Student();
        $students -> nim = $request -> nim;
        $students -> nama = $request -> nama;
        $students -> email = $request -> email;
        $students -> prodi = $request -> prodi;

        if($students->save()){
            return redirect('/student')->with([
                'notifikasi' => 'data berhasil Disimpan !',
                'type' => 'succes'
            ]);
        }else {
            return redirect()->back()->with([
                'notifikasi' => 'data gagal disimpan',
                'type' => 'error'
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $student = Student::where(['nim' => $id]);

        if($student->count() < 1){
            return redirect('/student')->with([
                'notifikasi' => 'data siswa tidak ditemukan',
                'type' => 'error'
            ]);
        }

        return view('student.edit',['student'=>$student->first() ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request ->validate([
            'nim' => [
                'required',
                'unique:students,nim,' . $request -> old_nim . ',nim', 
            ],
            'nama' => 'required',
            'email' => 'required|Email',
            'prodi' => 'required',
        ],[
            'nim.required' => 'nim harus diisi.',
            'nim.unique' => 'nim sudah di gunakan.',
            'nama.required' => 'nama harus diisi.',
            'email.required' => 'email harus diisi.',
            'email.email' => 'format email tidak valid.',
            'prodi.required' => 'program studi harus diisi'
        ]);

        $student = Student::where('nim', $id)->first();
        $student -> nim = $request-> nim;
        $student -> nama = $request-> nama;
        $student -> email = $request-> email;
        $student -> prodi = $request-> prodi;

        if($student->save()){
            return redirect('/student')->with([
                "notifikasi" => "data berhasil di edit",
                "type" =>"success"
            ]);
        }else{
            return redirect()->back()->with([
                'notifikasi' => "data gagal diedit !",
                "type" => "error"
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::where(['nim' => $id]);
        if($student -> count() < 1){
            return redirect('/student')->with([
                "notifikasi" => "data siswa tidak ditemukan !",
                "type" => "error"
            ]);
        }if($student->first()->delete()){
            return redirect('/student')->with([
                'notifikasi' => 'data berhasil dihapus',
                'type' => 'succes'
            ]);
        }else{
            return redirect()->back()->with([
                'notifikasi' => 'data gagal dihapus !',
                'type' => 'error'  
            ]);
        }
    }
}
