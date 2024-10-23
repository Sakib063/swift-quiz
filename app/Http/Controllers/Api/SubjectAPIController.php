<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreSubjectAPIRequest;
use App\Http\Requests\UpdateSubjectAPIRequest;
use App\Http\Resources\SubjectAPIResource;
use App\Models\Subject;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class SubjectAPIController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
        try{
            DB::beginTransaction();
            $subject=(new Subject())->get_subject($request);
            $data=SubjectAPIResource::collection($subject);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json($throwable->getMessage(),500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSubjectAPIRequest $request){
        try{
            DB::beginTransaction();
            $subject=(new Subject())->store_subject($request);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message' => 'Subject created successfully.',
                'data'=>new SubjectAPIResource($subject)
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message' => $throwable->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        try{
            DB::beginTransaction();
            $data=new SubjectAPIResource($subject);
            DB::commit();
            return response()->json($data);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message' => $throwable->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSubjectAPIRequest $request, Subject $subject){
        try{
            DB::beginTransaction();
            (new Subject())->update_subject($request, $subject);
            DB::commit();
            return response()->json([
                'status'=>201,
                'message' => 'Subject Updated successfully.',
                'data'=>new SubjectAPIResource($subject)
            ]);        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message' => $throwable->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject){
        try{
           DB::beginTransaction();
           (new Subject())->delete_subject($subject);
           DB::commit();
           return response()->json(['message' => 'Subject deleted successfully.'], 200);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message' => $throwable->getMessage()], 500);
        }
    }
}
