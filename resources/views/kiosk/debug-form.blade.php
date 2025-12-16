<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Debug Form</title>
</head>
<body>
    <h1>Test Form Submission</h1>
    
    <form id="test-form">
        @csrf
        <input type="hidden" name="service_id" value="1">
        
        <div>
            <label>Nama:</label>
            <input type="text" name="customer_name" value="Test Customer">
        </div>
        
        <div>
            <label>Telepon:</label>
            <input type="text" name="customer_phone" value="08123456789">
        </div>
        
        <div>
            <label>Email:</label>
            <input type="email" name="customer_email" value="test@example.com">
        </div>
        
        <button type="button" onclick="submitForm()">Submit Test</button>
    </form>
    
    <div id="result"></div>
    
    <script>
    function submitForm() {
        const form = document.getElementById('test-form');
        const formData = new FormData(form);
        
        fetch('/kiosk/take-number', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('result').innerHTML = 
                '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
        })
        .catch(error => {
            document.getElementById('result').innerHTML = 'Error: ' + error;
        });
    }
    </script>
</body>
</html>