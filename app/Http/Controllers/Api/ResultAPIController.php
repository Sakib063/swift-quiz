<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreResultAPIRequest;
use App\Http\Resources\ResultAPIResource;
use App\Models\Result;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ResultAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            DB::beginTransaction();
            $result=(new Result())->get_result();
            $data=ResultAPIResource::collection($result);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreResultAPIRequest $request)
    {
        try{
            DB::beginTransaction();
            $result=(new Result())->store_result($request);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Result created successfully',
                'data'=>new ResultAPIResource($result)
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Result $result)
    {
        try{
            DB::beginTransaction();
            $data=new ResultAPIResource($result);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Result $result)
    {
        try{
            DB::beginTransaction();
            (new Result())->update_result($request,$result);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Result updated successfully',
                'data'=>new ResultAPIResource($result)
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Result $result)
    {
        try{
            DB::beginTransaction();
            (new Result())->delete_result($result);
            DB::commit();
            return response()->json(['message'=>'Result deleted successfully']);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()]);
        }
    }
}
