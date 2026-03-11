<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $loan = Loan::all(); 
 
    return response()->json([ 
        'data'    => $loan,
        'message' => 'Loans retrieved successfully', 
    ], 200); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([ 
            'borrower_name'  => 'sometimes|required|string|max:255',
            'borrower_email' => 'sometimes|required|email|max:255',
            'book_title'     => 'sometimes|required|string|max:255',
            'borrowed_at'    => 'sometimes|date',
            'due_date'       => 'sometimes|date',
            'returned'       => 'sometimes|boolean',
            'status'         => 'sometimes|in:active,returned,overdue',
        ]);
 
    $loan = Loan ::create($validated); 
 
    return response()->json([ 
        'data'    => $loan, 
        'message' => 'emprunt created successfully', 
    ], 201); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $loan = Loan ::find($id); 
 
    if (!$loan) { 
        return response()->json([ 
            'message' => ' emprunt not found', 
        ], 404); 
    } 
 
    return response()->json([ 
        'data'    => $loan, 
        'message' => 'emprunt retrieved successfully', 
    ], 200); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $loan = Loan::find($id); 
 
    if (!$loan) { 
        return response()->json([ 
            'message' => 'emprunt not found', 
        ], 404); 
    } 
 
    $validated = $request->validate([ 
        'borrower_name'  => 'sometimes|required|string|max:255',
            'borrower_email' => 'sometimes|required|email|max:255',
            'book_title'     => 'sometimes|required|string|max:255',
            'borrowed_at'    => 'sometimes|date',
            'due_date'       => 'sometimes|date',
            'returned'       => 'sometimes|boolean',
            'status'         => 'sometimes|in:active,returned,overdue',
    ]); 
 
    $loan->update($validated); 
 
    return response()->json([ 
        'data'    => $loan, 
        'message' => 'emprunt updated successfully', 
    ], 200); 

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $loan = Loan::find($id);    
 
    if (!$loan) {           //on peux remplacer par $loan = Loan::findOrFail($id);
        return response()->json([ 
            'message' => 'loan not found', 
        ], 404); 
    } 
 
    $loan->delete(); 
 
    return response()->json([ 
        'message' => 'emprunt deleted successfully', 
    ], 204); 
    }
    public function markAsReturned(string $id)
    {
        $loan = Loan::find($id);
        if (!$loan) {           
        return response()->json([ 
            'message' => 'loan not found', 
        ], 404); }


        $loan->update([
            'returned' => true,
            'status'   => 'returned',
        ]);

         return response()->json([ 
        'message' => 'returned  successfully', 
    ], 200); 
    }

}