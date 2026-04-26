<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResultController extends Controller
{

    public function showResult()
    {
        $marks = 70;
        $result = "";

        if($marks >= 80 && $marks <= 100){
            $result = "You got A+";
        }elseif ($marks >= 70 && $marks <= 79){
            $result = "You got A";
        }elseif ($marks >= 60 && $marks <= 69){
            $result = "You got A-";
        }elseif ($marks >= 50 && $marks <= 59){
            $result = "You got B";
        }elseif ($marks >= 40 && $marks <= 49){
            $result = "You got C";
        }elseif ($marks >= 33 && $marks <= 39){
            $result = "You got D";
        }elseif ($marks >= 0 && $marks <= 32){
            $result = "You got F";
        }else{
            $result = "Invalid Number";
        }

        return view('result', compact('marks', 'result'));
    }
}

