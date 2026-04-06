<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Students fetched successfully.',
            'data' => Student::latest()->get(),
        ], 200);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate($this->rules());
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Validation error.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created successfully.',
            'data' => $student,
        ], 201);
    }

    public function show(string $id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'message' => 'Student not found.',
            ], 404);
        }

        return response()->json([
            'message' => 'Student fetched successfully.',
            'data' => $student,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'message' => 'Student not found.',
            ], 404);
        }

        try {
            $validated = $request->validate($this->rules($student->id));
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Validation error.',
                'errors' => $exception->errors(),
            ], 422);
        }

        $student->update($validated);

        return response()->json([
            'message' => 'Student updated successfully.',
            'data' => $student->fresh(),
        ], 200);
    }

    public function destroy(string $id)
    {
        $student = Student::find($id);

        if (! $student) {
            return response()->json([
                'message' => 'Student not found.',
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.',
        ], 200);
    }

    protected function rules(?int $studentId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($studentId),
            ],
            'phone' => ['required', 'string', 'max:20'],
            'course' => ['required', 'string', 'max:255'],
        ];
    }
}
