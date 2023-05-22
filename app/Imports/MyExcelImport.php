<?php

namespace App\Imports;

use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class MyExcelImport implements ToCollection
{
    /**
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            Student::create([
                'apogee' => $row[0],
                'cne' => $row[1],
                'niveau' => $row[2],
                'prenom' => $row[3],
                'nom' => $row[4],
                'genre' => $row[5],
                'datenaissance' => date('Y-m-d', strtotime($row[6])),
                'email_perso' => $row[7],
                'email_academic' => $row[8],
                'address' => $row[9],
                'telephone' => $row[10],
                'password' => $row[11],
                'date_debut' => date('Y-m-d', strtotime($row[12])),
                'date_fin' => date('Y-m-d', strtotime($row[13])),
                'description' => $row[14],
            ]);
        }   
    }   
}
