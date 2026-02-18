<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Upload Lesson</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fc; margin: 0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .admin-card { background: white; width: 450px; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-top: 8px solid #2e3192; }
        h2 { color: #1b1464; margin-top: 0; text-align: center; }
        label { display: block; margin-top: 15px; margin-bottom: 5px; font-weight: 600; color: #555; font-size: 14px; }
        input, textarea, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; font-size: 14px; }
        input:focus { border-color: #3498db; outline: none; }
        .btn-submit { width: 100%; background: #27ae60; color: white; padding: 14px; border: none; border-radius: 10px; font-weight: bold; font-size: 16px; margin-top: 25px; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { background: #219150; transform: translateY(-2px); }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #777; font-size: 13px; }
    </style>
</head>
<body>

<div class="admin-card">
    <h2>🚀 Upload Lesson</h2>
    
    <form action="process_upload.php" method="POST" enctype="multipart/form-data">
        <label>Lesson Title</label>
        <input type="text" name="title" placeholder="e.g. Introduction to PHP" required>

        <label>Description</label>
        <textarea name="description" rows="3" placeholder="Brief details about this module..."></textarea>

        <label>Resource Type</label>
        <select name="upload_type" id="upload_type" onchange="toggleInput()">
            <option value="file">📁 Local File (PDF, Video, etc.)</option>
            <option value="link">🔗 External Link (URL)</option>
        </select>

        <div id="file_input_area">
            <label>Select File</label>
            <input type="file" name="lesson_file">
            <small style="color: #999;">Maximum size: 50MB</small>
        </div>

        <div id="link_input_area" style="display:none;">
            <label>Paste Link (URL)</label>
            <input type="url" name="lesson_link" placeholder="https://youtube.com/watch?v=...">
        </div>

        <button type="submit" class="btn-submit">PUBLISH LESSON</button>
        <a href="dashboard.php" class="back-link">← Return to Dashboard</a>
    </form>
</div>

<script>
    function toggleInput() {
        const type = document.getElementById('upload_type').value;
        const fileArea = document.getElementById('file_input_area');
        const linkArea = document.getElementById('link_input_area');

        if (type === 'file') {
            fileArea.style.display = 'block';
            linkArea.style.display = 'none';
        } else {
            fileArea.style.display = 'none';
            linkArea.style.display = 'block';
        }
    }
</script>

</body>
</html>