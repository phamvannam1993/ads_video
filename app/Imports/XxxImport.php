<?php


namespace App\Imports;

use App\Xxx;
use Maatwebsite\Excel\Concerns\ToModel;

class XxxImport implements ToModel
{
    /**
     * @param array $row
     *
     * @return Xxx|null
     */
    public function model(array $row)
    {

        return $row[0];
        return new User([
           'name' => $row[0],
           'email' => $row[1],
        ]);
    }
}
