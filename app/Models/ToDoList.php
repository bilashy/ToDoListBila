<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\DaftarTugas;

class ToDoList extends Model
{
    use SoftDeletes;

    protected $table = 'to_do_lists';

    protected $fillable = [
        'nama',
    ];

    public function daftarTugas()
    {
        return $this->hasMany(DaftarTugas::class, 'todolist_id');
    }
}
