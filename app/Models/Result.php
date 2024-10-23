<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Result extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public const ACTIVE=1;
    public const INACTIVE=2 ;
    public const ACTIVE_LIST=[
        self::ACTIVE=>"Active",
        self::INACTIVE=>"Inactive",
    ];

    public function get_status(){
        return self::ACTIVE_LIST[$this->status];
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo{
        return $this->belongsTo(Exam::class);
    }

    private function prepare_data(Request $request){
        return[
            'number'=>$request->input('number'),
            'exam_id'=>$request->input('exam_id'),
            'user_id'=>$request->input('user_id'),
        ];
    }

    public function get_result(){
        $query=self::query()->get();
    }

    public function store_result(Request $request){
        return self::query()->create($this->prepare_data($request));
    }

    public function update_result(Request $request,Result $result){
        $result->update($this->prepare_data($request));
    }

    public function delete_result(Result $result){
        $result->delete();
    }
}
