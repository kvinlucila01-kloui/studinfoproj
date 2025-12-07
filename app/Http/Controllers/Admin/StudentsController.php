<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;

class StudentsController extends Controller
{
    public function index()
    {
        // Changed from get() to paginate() to fix the error
        $students = Student::with('user')->orderBy('last_name')->paginate(15);
        return view('admin.nav.students', compact('students'));
    }

    public function create()
    {
        return view('admin.nav.create-student');
    }

    public function store(Request $request)
    {
        // VALIDATION
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => ['required','min:8','regex:/^[A-Za-z0-9_.]+$/'],

            'first_name' => 'required',
            'last_name'  => 'required',
            'gender' => 'required',
            'birthday'   => 'required',
            'phone'      => 'required',

            'street'    => 'required',
            'barangay'  => 'required',
            'city'      => 'required',
            'province'  => 'required',
            'zip'       => 'required',

            'student_number' => 'required',
            'academic_year'  => 'required',
            'lrn'            => 'required',
            'college'        => 'required',
            'course'         => 'required',
            'year_level'     => 'required',
            'section'        => 'required',
        ]);

        // CREATE USER
        $user = User::create([
            'first_name'  => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name'   => $request->last_name,
            'gender'     => $request->gender,
            'email'       => $request->email,
            'phone'       => $request->phone,
            'birthday'    => $request->birthday,

            'house_no' => $request->house_no,
            'street'   => $request->street,
            'barangay' => $request->barangay_name,
            'city'     => $request->city_name,
            'province' => $request->province_name,
            'zip'      => $request->zip,

            'password' => $request->password,
            'role'     => 'student',
        ]);

        // CREATE STUDENT
        Student::create([
            'user_id'     => $user->id,

            'first_name'  => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name'   => $request->last_name,
            'gender'     => $request->gender,
            'birthday'    => $request->birthday,
            'phone'       => $request->phone,

            'house_no' => $request->house_no,
            'street'   => $request->street,
            'barangay' => $request->barangay_name,
            'city'     => $request->city_name,
            'province' => $request->province_name,
            'zip'      => $request->zip,

            'student_number' => $request->student_number,
            'academic_year'  => $request->academic_year,
            'lrn'            => $request->lrn,
            'college'        => $request->college,
            'course'         => $request->course,
            'year_level'     => $request->year_level,
            'section'        => $request->section,
        ]);

        return redirect()->route('admin.students')
            ->with('success', 'Student added successfully!');
    }

    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        return view('admin.nav.edit-student', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::with('user')->findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'middle_name' => 'nullable',
            'last_name' => 'required',
            'gender' => 'required',

            'email' => 'required|email',

            'password' => 'nullable|min:6',

            'birthday' => 'required|date',
            'phone' => 'required',

            'street' => 'required',
            'barangay' => 'required',
            'city' => 'required',
            'province' => 'required',
            'zip' => 'required',
            'house_no' => 'nullable',

            'academic_year' => 'required',
            'student_number' => 'required',
            'lrn' => 'required',

            'college' => 'required',
            'course' => 'required',

            'year_level' => 'required',
            'section' => 'required',
        ]);

        // UPDATE USER
        $user = $student->user;
        $user->email = $request->email;
        $user->gender = $request->gender;


        if ($request->password) {
            $user->password = $request->password;
        }

        $user->save();

        // UPDATE STUDENT
        $student->update([
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'birthday' => $request->birthday,
            'phone' => $request->phone,

            'street' => $request->street,
            'barangay' => $request->barangay_name,
            'city'     => $request->city_name,
            'province' => $request->province_name,
            'zip'      => $request->zip,
            'house_no' => $request->house_no,

            'academic_year' => $request->academic_year,
            'student_number' => $request->student_number,
            'lrn' => $request->lrn,
            'college' => $request->college,
            'course' => $request->course,
            'year_level' => $request->year_level,
            'section' => $request->section,
        ]);

        return redirect()->route('admin.students')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->user->delete();
        $student->delete();

        return redirect()->route('admin.students')
            ->with('success', 'Student deleted!');
    }
}