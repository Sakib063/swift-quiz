<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreExamAPIRequest;
use App\Http\Requests\UpdateExamAPIRequest;
use App\Http\Resources\ExamAPIResource;
use App\Models\Exam;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExamAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try{
            DB::beginTransaction();
            $exam=(new Exam())->get_exam($request);
            DB::commit();
            $data=ExamAPIResource::collection($exam);
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreExamAPIRequest $request)
    {
        try{
            DB::beginTransaction();
            $exam=(new Exam())->store_exam($request);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Exam created successfully',
                'data'=>new ExamAPIResource($exam)
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam)
    {
        try{
            DB::beginTransaction();
            $data=new ExamAPIResource($exam);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExamAPIRequest $request, Exam $exam)
    {
        try{
            DB::beginTransaction();
            (new Exam())->update_exam($request, $exam);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Exam updated successfully',
                'data'=>new ExamAPIResource($exam)
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exam $exam){
        try{
            DB::beginTransaction();
            (new Exam())->delete_exam($exam);
            DB::commit();
            return response()->json(['message'=>'Exam deleted successfully']);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }
}
