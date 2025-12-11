<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesignationController extends Controller
{
    /**
     * Display a listing of designations
     */
    public function index(Request $request)
    {
        $query = Designation::with('department');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('department', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by department
        if ($request->has('department_id')) {
            $query->where('department_id', $request->get('department_id'));
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->get('status'));
        }

        $designations = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $designations
        ]);
    }

    /**
     * Store a newly created designation
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'requirements' => 'nullable|string',
        ]);

        $designation = Designation::create($request->all());
        $designation->load('department');

        return response()->json([
            'success' => true,
            'message' => 'Designation created successfully',
            'data' => $designation
        ], 201);
    }

    /**
     * Display the specified designation
     */
    public function show(Designation $designation)
    {
        $designation->load('department');

        return response()->json([
            'success' => true,
            'data' => $designation
        ]);
    }

    /**
     * Update the specified designation
     */
    public function update(Request $request, Designation $designation)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
            'min_salary' => 'nullable|numeric|min:0',
            'max_salary' => 'nullable|numeric|min:0|gte:min_salary',
            'requirements' => 'nullable|string',
        ]);

        $designation->update($request->all());
        $designation->load('department');

        return response()->json([
            'success' => true,
            'message' => 'Designation updated successfully',
            'data' => $designation
        ]);
    }

    /**
     * Remove the specified designation
     */
    public function destroy(Designation $designation)
    {
        // Check if designation has employees
        if ($designation->employees()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete designation with existing employees'
            ], 422);
        }

        $designation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Designation deleted successfully'
        ]);
    }

    /**
     * Get designations by department
     */
    public function byDepartment(Department $department)
    {
        $designations = $department->designations()
                                 ->where('status', 'active')
                                 ->get();

        return response()->json([
            'success' => true,
            'data' => $designations
        ]);
    }
}