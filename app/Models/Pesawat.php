<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesawat extends Model
{
     protected $table = 'tbpesawat';

    //mendefinisikan primary keyy dari tabel
    //ini hanya berlaku jika primary key bukan 'id'
    protected $primaryKey = 'id';

    //field yang bisa kita isi
    protected $fillable = ['brand', 'type', 'description', 'price', 'stock'];
}
