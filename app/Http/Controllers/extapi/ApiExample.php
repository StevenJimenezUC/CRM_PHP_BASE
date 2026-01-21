<?php

namespace App\Http\Controllers\extapi;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ApiExample extends Controller
{

    /**
     * Example of api title - store
     * 
     * Store a newly created resource in storage.
     * 
     * @param  Request  $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'This is an example of an extenal api - store'
        ]);
    }

    /**
     * Example of api title - show
     * 
     * Display the specified resource.
     * 
     * @param  string  $id
     * @return JsonResponse
     */
    public function show(string $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'This is an example of an extenal api - show'
        ]);
    }

    /**
     * Example of api title - update
     * 
     * Update the specified resource in storage.
     * 
     * @param  Request  $request
     * @param  string  $id
     * @return JsonResponse
     */
    public function update(Request $request, string $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'This is an example of an extenal api - update'
        ]);
    }

    /**
     * Example of api title - destroy
     * 
     * Remove the specified resource from storage.
     * 
     * @param  string  $id
     * @return JsonResponse
     */
    public function destroy(string $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => 'This is an example of an extenal api - destroy'
        ]);
    }
}
