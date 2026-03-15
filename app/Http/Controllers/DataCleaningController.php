<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataCleaningController extends Controller
{
    public function clean(Request $request)
    {
        try {

            $request->validate([
                'file' => 'required|file|mimes:csv,txt',
                'options' => 'required|array'
            ]);

            $options = $request->input('options');


            $file = $request->file('file');
            $path = $file->getRealPath();

            $rows = [];
            if (($handle = fopen($path, 'r')) !== false) {
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    $rows[] = $data;
                }
                fclose($handle);
            }

            if (count($rows) < 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'CSV file contains no data.'
                ], 400);
            }

            // Separate header and data
            $header = array_shift($rows);
            $data = $rows;


            if (in_array('duplicates', $options)) {
                $data = $this->removeDuplicates($data);
            }

            if (in_array('missing', $options)) {
                $data = $this->removeMissingValues($data);
            }

            if (in_array('normalize', $options)) {
                $data = $this->normalizeTextFields($data);
            }

            if (in_array('numeric', $options)) {
                $data = $this->validateNumericFields($data);
            }


            $filename = 'cleaned_' . time() . '.csv';
            $storagePath = storage_path('app/public/' . $filename);

            $output = fopen($storagePath, 'w');
            fputcsv($output, $header);

            foreach ($data as $row) {
                fputcsv($output, $row);
            }

            fclose($output);


            return response()->json([
                'success' => true,
                'message' => 'Data cleaned successfully.',
                'download_url' => asset('storage/' . $filename)
            ]);
        } catch (\Exception $e) {

            Log::error('Data Cleaning Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cleaning the data.'
            ], 500);
        }
    }



    private function removeDuplicates(array $data): array
    {
        $unique = [];
        $seen = [];

        foreach ($data as $row) {
            $key = implode('|', $row);
            if (!isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $row;
            }
        }

        return $unique;
    }

    private function removeMissingValues(array $data): array
    {
        return array_values(array_filter($data, function ($row) {
            foreach ($row as $value) {
                if (
                    $value === null ||
                    trim($value) === '' ||
                    strtoupper(trim($value)) === 'N/A' ||
                    strtoupper(trim($value)) === 'NA'
                ) {
                    return false;
                }
            }
            return true;
        }));
    }

    private function normalizeTextFields(array $data): array
    {
        foreach ($data as &$row) {
            foreach ($row as &$value) {
                if (!is_numeric($value)) {
                    $value = ucwords(strtolower(trim($value)));
                }
            }
        }
        return $data;
    }

    private function validateNumericFields(array $data): array
    {
        return array_values(array_filter($data, function ($row) {
            foreach ($row as $value) {
                if (preg_match('/^-?\d+(\.\d+)?$/', $value)) {
                    continue;
                }

                if (!is_numeric($value) && preg_match('/[0-9]/', $value)) {
                    return false;
                }
            }
            return true;
        }));
    }
}
