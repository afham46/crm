<?php

namespace App\Imports;

use App\Models\lead;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
class LeadsImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new lead([

        'name' => $row[1],
        'title' => $row[2],
        'lead_status' => $row[3],
        'email' => $row[4],
        'phone_number' => $row[5],
        'lead_source' => $row[6],
        'city' => $row[7],
        'country' => $row[8],
        'description' => $row[9],
        'client_id' => $row[10],
        'user_id' => $row[11],
        ]);
    }
}
