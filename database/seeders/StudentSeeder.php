<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path:'database/json/students.json');
        $students = collect(json_decode($json));

        $students->each(function($student){
            student::create([
          'name'=>  $student->name,
           'email'=> $student->email,
           'city'=> $student->city,
           'age'=> $student->age,
            ]);
        });   
            

        

        
    }
}
