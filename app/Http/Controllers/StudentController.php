<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StudentController extends Controller
{
    public function showUser(){
        // Raw Sql queries
        $students = DB::table('students')
        // ->selectRaw('count(*) as student_count,age')
        // or
        ->select(DB::raw('count(*) as student_count'),'age')
        // ->whereRaw('age > ? and name like ?',[23,'f%'])
        ->groupByRaw('age,city')
        ->havingRaw('age > ?', [23])
        ->toSql();
        return $students;

        // $student = DB::statement("drop table migrations");

        // $student = DB::delete("delete from students where id = ?",[11]) ;
        // return $student;

        // $student = DB::update("update students set email = 'test@gmail.com' where id = ?",[1]) ;
        // return $student;

        // $student = DB::select("select name,age from students where id = :id_no", 
        // ['id_no'=>3]);
        // return $student;

        // $student = DB::insert("insert into students(name,email,city,age) 
        // values(?,?,?,?)" ,["urhaan","u@gmail.com"]) ;
        // return $student;
    }
}
