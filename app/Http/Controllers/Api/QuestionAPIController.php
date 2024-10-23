<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreQuestionAPIRequest;
use App\Http\Requests\UpdateQuestionAPIRequest;
use App\Http\Resources\QuestionAPIResource;
use App\Models\Question;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class QuestionAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try{
            DB::beginTransaction();
            $question=(new Question())->get_question($request);
            DB::commit();
            $data=QuestionAPIResource::collection($question);
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreQuestionAPIRequest $request)
    {
        try{
            DB::beginTransaction();
            $question=(new Question())->store_question($request);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Question created successfully',
                'data'=>new QuestionAPIResource($question),
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Question $question)
    {
        try{
            DB::beginTransaction();
            $data=new QuestionAPIResource($question);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateQuestionAPIRequest $request, Question $question)
    {
        try{
            DB::beginTransaction();
            (new Question())->update_question($request,$question);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Question updated successfully',
                'data'=>new QuestionAPIResource($question),
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        try{
            DB::beginTransaction();
            (new Question())->delete_question($question);
            DB::commit();
            return response()->json(['message'=>'Question deleted successfully']);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }
}
