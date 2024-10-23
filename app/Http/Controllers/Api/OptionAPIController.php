<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreOptionAPIRequest;
use App\Http\Requests\UpdateOptionAPIRequest;
use App\Http\Resources\OptionAPIResource;
use App\Models\Option;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class OptionAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try{
            DB::beginTransaction();
            $option=(new Option())->get_option($request);
            DB::commit();
            $data=OptionAPIResource::collection($option);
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
    public function store(StoreOptionAPIRequest $request)
    {
        try{
            DB::beginTransaction();
            $option=(new Option())->store_option($request);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Option created successfully',
                'data'=>new OptionAPIResource($option)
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
    public function show(Option $option)
    {
        try{
            DB::beginTransaction();
            $data=new OptionAPIResource($option);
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
    public function update(UpdateOptionAPIRequest $request, Option $option)
    {
        try{
            DB::beginTransaction();
            (new Option())->update_option($request,$option);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message'=>'Option updated successfully',
                'data'=>new OptionAPIResource($option)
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
    public function destroy(Option $option)
    {
        try{
            DB::beginTransaction();
            (new Option())->delete_option($option);
            DB::commit();
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(["message"=>$throwable->getMessage()]);
        }
    }
}
