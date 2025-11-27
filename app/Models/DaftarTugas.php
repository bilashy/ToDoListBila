<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ToDoList;

class DaftarTugas extends Model
{
    use SoftDeletes;

    protected $table = 'daftar_tugas';

    protected $fillable = [
        'todolist_id',
        'nama',
        'status',
        'deadline',
    ];

    public function toDoList()
    {
        return $this->belongsTo(ToDoList::class, 'todolist_id');
    }
}
