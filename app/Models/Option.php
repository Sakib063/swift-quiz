<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Option extends Model
{
    use SoftDeletes;

    protected $guarded=[];

    public const ACTIVE=1;
    public const INACTIVE=2;

    public const ACTIVE_LIST=[
        self::ACTIVE=>'Active',
        self::INACTIVE=>'Inactive',
    ];

    public function get_status(){
        return self::ACTIVE_LIST[$this->status];
    }

    public const CORRECT=1;
    public const NOT_CORRECT=2;

    public const ANSWER_LIST=[
        self::CORRECT=>'Correct',
        self::NOT_CORRECT=>'Not Correct',
    ];

    public function get_answer(){
        return self::ANSWER_LIST[$this->is_correct];
    }

    public function question(): BelongsTo{
        return $this->belongsTo(Question::class);
    }

    private function prepare_data(Request $request){
        return[
            'option_number'=>$request->input('option_number'),
            'title'=>$request->input('title'),
            'is_correct'=>$request->input('is_correct'),
            'question_id'=>$request->input('question_id'),
            'status'=>$request->input('status'),
        ];
    }

    public function get_option(Request $request){
        $query=self::query()->with('question');
        if($request->input('title')){
            $query->where('title','like','%'.$request->input('title').'%');
        }
        return $query->get();
    }

    public function store_option(Request $request){
        return self::query()->create($this->prepare_data($request));
    }

    public function update_option(Request $request,Option $option){
        $option->update($this->prepare_data($request));
    }

    public function delete_option(Option $option){
        $option->delete();
    }
}
