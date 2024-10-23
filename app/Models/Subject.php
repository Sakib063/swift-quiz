<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;

class Subject extends Model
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

    private function prepare_data(Request $request){
        return[
            'name'=>$request->input('name'),
            'status'=>$request->input('status'),
        ];
    }

    public function get_subject(Request $request){
        $query=self::query();
        if($request->input('name')){
            $query->where('name','like','%'.$request->input('name').'%');
        }
        return $query->get();
    }

    public function store_subject(Request $request){
        return self::query()->create($this->prepare_data($request));
    }
    public function update_subject(Request $request,Subject $subject){
        $subject->update($this->prepare_data($request));
    }

    public function delete_subject(Subject $subject){
        $subject->delete();
    }
}
