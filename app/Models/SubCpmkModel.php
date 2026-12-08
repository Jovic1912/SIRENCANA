<?php

namespace App\Models;

use CodeIgniter\Model;

class SubCpmkModel extends Model
{
    protected $table         = 'sub_cpmk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['cpmk_id', 'kode', 'deskripsi'];
}
