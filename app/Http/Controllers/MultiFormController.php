<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Log;

class MultiFormController extends Controller
{
    public function step1()
    {
        return view('form.step1');
    }
    public function step1Post(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required'
        ]);

        session([
            'form.name' => $request->name,
            'form.age' => $request->age
        ]);

        return redirect('step2');
    }
    public function step2()
    {
        return view('form.step2');
    }
    public function step2Post(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        session([
            'form.email' => $request->email,
            'form.phone' => $request->phone
        ]);

        return redirect('step3');
    }
    public function step3()
    {
        return view('form.step3');
    }
    public function submit()
    {
        Log::info('Form data: ', session('form'));
       $formdata = session('form');
       
       $student = new Student();
       $student->name = $formdata[ 'name' ];
       $student->age = $formdata['age'];
       $student->email = $formdata['email'];
       $student->phone = $formdata['phone'];
       $student->address = request('address');
       $student->save();

         return redirect('/students');
    }
    public function students()
    {
        $students = Student::all();
        return view('students.index', ['students'=>$students]);

    }
}
