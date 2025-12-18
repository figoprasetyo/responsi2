<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todolist extends Model
{
    protected $table = 'todolist';
    protected $primaryKey = 'id';

    protected $fillable = [
        'aktivitas',
        'deskripsi',
        'status_tugas',
        'tgl_target'
    ];
}
