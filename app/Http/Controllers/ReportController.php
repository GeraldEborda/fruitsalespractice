<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
   
    public function index(Request $request){
        
        $query = Fruit::query();
        
        if($request->filled('category')){
            $query->where('category',$request->category);
        }

        
        if($request->filled('availability')){
            $query->where('is_available',$request->availability);
        }

        $fruits = $query->get();

        $categories = Fruit::distinct()->orderBy('category')->pluck('category');

        return view ('reports.index', compact('categories','fruits'));
    }

    public function exportPdf(Request $request){
        
        $query = Fruit::query();
        
        if($request->filled('category')){
            $query->where('category',$request->category);
        }

        
        if($request->filled('availability')){
            $query->where('is_available',$request->availability);
        }

        $fruits = $query->get();

        return Pdf::loadView('reports.pdf', compact('fruits'))->download('fruit-report.pdf');
    }

        public function exportCsv(Request $request){
        
        $query = Fruit::query();
        
        if($request->filled('category')){
            $query->where('category',$request->category);
        }

        
        if($request->filled('availability')){
            $query->where('is_available',$request->availability);
        }

        $fruits = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename ="fruit-export.csv"'
        ];

        $callback = function() use ($fruits){
            $file = fopen('php://output','w');

            fputcsv($file, ['Name','Category','Price/kg','Stock','Available','Description']);

            foreach ($fruits as $fruit) {
                fputcsv($file, [
                    $fruit -> name,
                    $fruit -> category,
                    $fruit -> price,
                    $fruit -> stock,
                    $fruit -> is_available ? 'Yes': 'No',
                    $fruit -> description,
                ]);
            }

            fclose($file);
        };
        return response()->stream($callback, 200,$headers);
    }
}
