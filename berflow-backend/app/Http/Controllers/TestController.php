<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $request)
    {

    //    $input = 'fever';
    //    $input = 'rash';
        $input = 'fever, cough, sore throat';

        $script = 'C:\\Users\\amirm\\projects\\model\\ml\\predict.py';

        $command = "python " . escapeshellarg($script) . ' ' . escapeshellarg($input);

        $output = [];
        $status = 0;

        exec($command, $output, $status);

        if ($status === 0) {
            dd(implode("\n", $output));
        } else {
            dd([
                'error'  => 'Script failed',
                'status' => $status,
                'output' => $output,
                'command'=> $command
            ]);
        }

        return response()->json([
            'input' => $input,
            'prediction' => trim($output),
        ]);

        // $input = strtolower($request->input('q'));
        $input = 'allergy';

        $inputSymptoms = array_map('trim', explode(',', strtolower($input)));

        $folder = storage_path('app/data');
        $files = scandir($folder);

        $allData = [];

        foreach ($files as $file) {
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            if (!in_array($ext, ['json', 'csv'])) continue;

            $path = $folder . '/' . $file;
            $content = file_get_contents($path);

            if ($ext === 'json') {
                $json = json_decode($content, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {

                    $flattened = json_encode($json);


                    if (stripos($flattened, $input) !== false) {
                        foreach ($json['states'] ?? [] as $stateKey => $stateData) {
                            $matches = [];

                            if (!empty($stateData['codes'])) {
                                foreach ($stateData['codes'] as $code) {
                                    if (isset($code['display']) && stripos($code['display'], $input) !== false) {
                                        $matches[] = $code['display'];
                                    }
                                }
                            }


                            if (!empty($stateData['complex_transition'])) {
                                foreach ($stateData['complex_transition'] as $transition) {
                                    if (isset($transition['condition']['codes'])) {
                                        foreach ($transition['condition']['codes'] as $condCode) {
                                            if (isset($condCode['display']) && stripos($condCode['display'], $input) !== false) {
                                                $matches[] = $condCode['display'] . " (Condition)";
                                            }
                                        }
                                    }
                                }
                            }

                            if (!empty($matches)) {
                                $allData[] = [
                                    'diagnosis' => 'N/A',
                                    'symptoms' => implode(', ', $matches),
                                    'source' => $file,
                                ];
                            }
                        }
                    }
                }
            }

            if ($ext === 'csv') {
                $rows = array_map('str_getcsv', explode(PHP_EOL, $content));
                foreach ($rows as $row) {
                    if (count($row) >= 2) {
                        $symptoms = array_map('trim', explode(',', strtolower($row[0])));
                        $diagnosis = trim($row[1]);
                        $allData[] = [
                            'symptoms' => $symptoms,
                            'diagnosis' => $diagnosis,
                            'source' => $file,
                        ];
                    }
                }
            }
        }

        // Match input symptoms
        if (str_contains($input, ',')) {
        // Input is a symptom list
            $inputSymptoms = array_map('trim', explode(',', strtolower($input)));

            $bestMatches = collect($allData)->map(function ($record) use ($inputSymptoms) {
                $matchCount = count(array_intersect($inputSymptoms, $record['symptoms']));
                return [
                    'diagnosis' => $record['diagnosis'],
                    'symptoms' => implode(', ', $record['symptoms']),
                    'source' => $record['source'],
                    'match_count' => $matchCount,
                ];
            })->sortByDesc('match_count')->filter(fn($x) => $x['match_count'] > 0)->values()->all();
        } else {
            // Input is a single-word diagnosis
            $bestMatches = collect($allData)->filter(function ($record) use ($input) {
                return strcasecmp(trim($record['diagnosis']), trim($input)) === 0;
            })->values()->all();
        }

        dd(['searchString' => $input, 'matches' => $bestMatches ]);


        return view('file-search.index', [
            'searchString' => $request->input('q'),
            'matches' => $bestMatches,
        ]);
    }
}
