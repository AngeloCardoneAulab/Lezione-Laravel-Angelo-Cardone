<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
   public function homepage () {
        $title = "Ciao a tutti benvenuti";
        return view('welcome',  [ 'title' => $title  ]  );

    }

    public function chiSiamo(){

    $students = [
        [  "id" => 1, "name" => "Noemi" , "surname" => "Carpintieri"  ],
         [  "id" => 2, "name" => "Felice" , "surname" => "Carbone"  ],
          [  "id" => 3, "name" => "Luca" , "surname" => "Vetere"  ],
           [  "id" => 4, "name" => "Stefano" , "surname" => "Serafini" ],
    ];

    return view('chiSiamo', [ 'students' => $students ] );

    }


    public function student($id){
        
         $students = [
            [  "id" => 1, "name" => "Noemi" , "surname" => "Carpintieri" , "age" => 26  ],
            [  "id" => 2, "name" => "Felice" , "surname" => "Carbone" , "age" => 25  ],
            [  "id" => 3, "name" => "Luca" , "surname" => "Vetere", "age" => 27  ],
            [  "id" => 4, "name" => "Stefano" , "surname" => "Serafini" , "age" =>  30 ],
        ];

        // PER OGNI SINGOLO STUDENTE DOBBIAMO DINAMICAMENTE CREARE UNA PAGINA DI DETTAGLIO 

        foreach( $students as $student ){
            if($id == $student['id']){
                return view( "dettaglio-studente",  [ 'student' => $student ]    );
            }
        }
    }

    

}
