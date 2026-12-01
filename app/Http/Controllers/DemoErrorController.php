<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Intentionally buggy endpoint used to demonstrate Laravel Cloud Issues.
 */
class DemoErrorController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        /** @var array<int, int> $submittedGrades */
        $submittedGrades = [];

        return response()->json([
            'course' => 'COMP2245',
            'average' => $this->calculateAverageGrade($submittedGrades),
        ]);
    }

    /**
     * Calculate the average grade. Bug: does not guard against an empty list.
     *
     * @param  array<int, int>  $grades
     */
    private function calculateAverageGrade(array $grades): float
    {
        return array_sum($grades) / count($grades);
    }
}
