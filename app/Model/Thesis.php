<?php

namespace Model;

use Illuminate\Database\Eloquent\Model;

class Thesis extends Model
{
    public $timestamps = false;
    protected $table = 'thesis';
    protected $primaryKey = 'Dissertation_ID';

    protected $fillable = [
        'Topic',
        'Defense_date',
<<<<<<< HEAD
        'Status',
        'Graduate student_ID'
=======
        'Graduate student_ID',
        'Status'
>>>>>>> 2aa2f000763790b67532bb53af32dcd60c85714c
    ];

    public function student()
    {
        return $this->belongsTo(GraduateStudent::class, 'Graduate student_ID', 'Graduate student_ID');
    }
}