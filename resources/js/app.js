import './bootstrap';

document.getElementById('runBtn').addEventListener('click', async () => {
    const fileInput = document.getElementById('csvFile');
    const statusDiv = document.getElementById('status');
    const downloadLink = document.getElementById('downloadLink');

    statusDiv.classList.add('hidden');
    downloadLink.classList.add('hidden');

    if (!fileInput.files.length) {
        showStatus('Please upload a CSV file.', 'error');
        return;
    }

    // Collect selected options
    const options = [];
    document.querySelectorAll('input[type="checkbox"]:checked')
        .forEach(cb => options.push(cb.value));

    if (options.length === 0) {
        showStatus('Select at least one cleaning option.', 'error');
        return;
    }

    const formData = new FormData();
    formData.append('file', fileInput.files[0]);
    options.forEach(opt => formData.append('options[]', opt));

    try {
        showStatus('Processing file...', 'info');

        const response = await axios.post('/clean-data', formData, {
            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),
                'Content-Type': 'multipart/form-data'
            }
        });

        const data = response.data;

        if (!data.success) {
            showStatus(data.message || 'Cleaning failed.', 'error');
            return;
        }

        showStatus(data.message, 'success');

        downloadLink.href = data.download_url;
        downloadLink.classList.remove('hidden');

    } catch (error) {
        console.error(error);

        if (error.response && error.response.data?.message) {
            showStatus(error.response.data.message, 'error');
        } else {
            showStatus('An unexpected error occurred.', 'error');
        }
    }
});

function showStatus(message, type) {
    const statusDiv = document.getElementById('status');
    statusDiv.textContent = message;

    statusDiv.className = 'text-sm rounded-lg px-4 py-3';

    if (type === 'success') {
        statusDiv.classList.add('bg-emerald-100', 'text-emerald-700');
    } else if (type === 'error') {
        statusDiv.classList.add('bg-red-100', 'text-red-700');
    } else {
        statusDiv.classList.add('bg-yellow-100', 'text-yellow-800');
    }

    statusDiv.classList.remove('hidden');
}
