<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;
    protected $fillable = [
        'peserta_nama',
        'peserta_email',
        'rate_panitia',
        'feedback_panitia',
        'rate_pos1',
        'feedback_pos1',
        'rate_pos2',
        'feedback_pos2',
        'rate_pos3',
        'feedback_pos3',
        'rate_pos4',
        'feedback_pos4',
        'rate_pos5',
        'feedback_pos5',
    ];
}
