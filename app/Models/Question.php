<?php

namespace App\Models;

use DemeterChain\B;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Question extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public const ACTIVE=1;
    public const INACTIVE=2;
    public const ACTIVE_LIST=[
        self::ACTIVE=>"Active",
        self::INACTIVE=>"Inactive",
    ];

    public function get_status(){
        return self::ACTIVE_LIST[$this->status];
    }

    public function options(): HasMany{
        return $this->hasMany(Option::class);
    }

    public function exam(): BelongsTo{
        return $this->belongsTo(Exam::class);
    }

    private function prepare_data(Request $request){
        return[
            'question_number'=>$request->input('question_number'),
            'title'=>$request->input('title'),
            'exam_id'=>$request->input('exam_id'),
            'status'=>$request->input('status'),
        ];
    }

    public function get_question(Request $request){
        $query=self::query();
        if($request->input('title')){
            $query->where('title','like','%'.$request->input('title').'%');
        }
        return $query->get();
    }

    public function store_question(Request $request){
        return self::query()->create($this->prepare_data($request));
    }

    public function update_question(Request $request,Question $question){
        $question->update($this->prepare_data($request));
    }

    public function delete_question(Question $question){
        $question->delete();
    }
}
