<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Exam extends Model
{
    use SoftDeletes;
    protected $guarded = [];

    public const ACTIVE=1;
    public const INACTIVE=2;
    public const ACTIVE_LIST=[
        self::ACTIVE=>"Active",
        self::INACTIVE=>"Inactive",
    ];

    public function subject(): BelongsTo{
        return $this->belongsTo(Subject::class);
    }

    public function get_status(){
        return self::ACTIVE_LIST[$this->status];
    }

    private function prepare_data(Request $request){
        return[
            'title'=>$request->input('title'),
            'subject_id'=>$request->input('subject_id'),
            'exam_date'=>$request->input('exam_date'),
            'status'=>$request->input('status'),
        ];
    }

    public function get_exam(Request $request){
        $query=Exam::query();
        if($request->input('title')){
            $query->where('title','like','%'.$request->input('title').'%');
        }
        return $query->get();
    }

    public function store_exam(Request $request){
        return self::query()->create($this->prepare_data($request));
    }

    public function update_exam(Request $request, Exam $exam){
        $exam->update($this->prepare_data($request));
    }

    public function delete_exam(Exam $exam){
        $exam->delete();
    }
}
