document.getElementById('fetch-example-job').addEventListener('click', function () {
    fetch(ajaxurl + '?action=sr_get_example_job')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const job = data.data.content[0];
                document.getElementById('example-job').textContent = JSON.stringify(job, null, 2);
            } else {
                document.getElementById('example-job').textContent = 'Помилка: ' + data.data;
            }
        });
});
