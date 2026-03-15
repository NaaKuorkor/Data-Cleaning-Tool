<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DataScrub – CSV Cleaning Tool</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-yellow-50 min-h-screen flex items-center justify-center px-4">

<div class="w-full max-w-xl bg-white border border-yellow-200 rounded-xl shadow-sm p-6 space-y-6">

    <!-- Header -->
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 bg-yellow-500 rounded flex items-center justify-center text-white">
            <i class="fa-solid fa-database text-sm"></i>
        </div>
        <h1 class="text-lg font-semibold text-neutral-800">DataScrub</h1>
    </div>

    <!-- Cleaning Options -->
    <div>
        <h2 class="text-sm font-medium text-neutral-700 mb-2">Cleaning Options</h2>
        <div class="space-y-2 text-sm">

            <label class="flex items-center gap-2">
                <input id="opt-duplicates" type="checkbox" value="duplicates"
                       class="accent-yellow-500">
                Remove duplicate records
            </label>

            <label class="flex items-center gap-2">
                <input id="opt-missing" type="checkbox" value="missing"
                       class="accent-yellow-500">
                Remove rows with missing values
            </label>

            <label class="flex items-center gap-2">
                <input id="opt-normalize" type="checkbox" value="normalize"
                       class="accent-yellow-500">
                Trim & normalize text fields
            </label>

            <label class="flex items-center gap-2">
                <input id="opt-numeric" type="checkbox" value="numeric"
                       class="accent-yellow-500">
                Validate numeric fields
            </label>

        </div>
    </div>

    <!-- File Upload -->
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-2">Upload CSV File</label>
        <input id="csvFile" type="file" accept=".csv"
               class="w-full border border-yellow-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-yellow-400">
    </div>

    <!-- Run Button -->
    <button id="runBtn"
        class="w-full bg-yellow-500 hover:bg-yellow-400 text-white py-2.5 rounded-lg text-sm font-medium flex items-center justify-center gap-2">
        <i class="fa-solid fa-play"></i>
        Run Cleaning
    </button>

    <!-- Status Message -->
    <div id="status" class="hidden text-sm rounded-lg px-4 py-3"></div>

    <!-- Download -->
    <a id="downloadLink"
       class="hidden w-full text-center bg-emerald-600 hover:bg-emerald-500 text-white py-2.5 rounded-lg text-sm font-medium flex items-center justify-center gap-2">
        <i class="fa-solid fa-download"></i>
        Download Cleaned CSV
    </a>

</div>

<script src="app.js"></script>
</body>
</html>
