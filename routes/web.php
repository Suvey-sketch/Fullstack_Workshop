<?php
use App\Http\Controllers\StudentController;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use App\Http\Controllers\CourseController;
Route::resource('courses', CourseController::class);
Route::resource('students', StudentController::class);