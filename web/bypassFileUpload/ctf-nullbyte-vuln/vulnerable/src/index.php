<?php
// vulnerable/src/index.php
// VULNERABLE LAB — DO NOT DEPLOY
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    $file = $_FILES['file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo "Upload error\n"; exit;
    }

    // 1) Quick MIME check using finfo (this is what naive apps do)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    // Accept just common image mimes
    $allowed = ['image/png','image/jpeg','image/gif'];
    if (!in_array($mime, $allowed)) {
        echo "Rejected: not accepted mime ($mime)\n"; exit;
    }

    // 2) Save file with original filename (no sanitization) - intentional vuln
    $dest = $uploadDir . basename($file['name']);
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        echo "Move failed\n"; exit;
    }
    chmod($dest, 0644);

    echo "Uploaded to: " . htmlentities($dest) . "<br/>\n";

    // 3) VULNERABLE BEHAVIOR: include the uploaded file
    // (This will cause PHP to parse any PHP inside the uploaded file.)
    exit;
}
?>
<!doctype html>
<html lang="vi">

<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Vulnerable Image+PHP Lab</title>
      <style>
      * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
      }

      body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
      }

      .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 800px;
            width: 100%;
            overflow: hidden;
      }

      .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            text-align: center;
      }

      .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
      }

      .header p {
            font-size: 1.2em;
            opacity: 0.95;
      }

      .content {
            padding: 40px;
      }

      .upload-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border: 2px dashed #667eea;
            transition: all 0.3s ease;
      }

      .upload-section:hover {
            border-color: #764ba2;
            background: #f0f1ff;
      }

      .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
            margin-bottom: 20px;
      }

      .file-input-wrapper input[type=file] {
            position: absolute;
            left: -9999px;
      }

      .file-input-label {
            display: block;
            padding: 20px;
            background: white;
            border: 2px solid #667eea;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1em;
            color: #667eea;
            font-weight: 600;
      }

      .file-input-label:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
      }

      .file-input-label::before {
            content: "📁 ";
            font-size: 1.3em;
            margin-right: 10px;
      }

      button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      }

      button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
      }

      button:active {
            transform: translateY(0);
      }

      .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #667eea, transparent);
            margin: 30px 0;
      }

      .files-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.8em;
      }

      .files-list {
            list-style: none;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            max-height: 300px;
            overflow-y: auto;
      }

      .files-list li {
            padding: 15px;
            margin-bottom: 10px;
            background: white;
            border-radius: 8px;
            transition: all 0.3s ease;
            border-left: 4px solid #667eea;
      }

      .files-list li:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
      }

      .files-list li a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
      }

      .files-list li a::before {
            content: "🖼️ ";
            margin-right: 10px;
            font-size: 1.2em;
      }

      .files-list li a:hover {
            color: #764ba2;
      }

      .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
            font-style: italic;
      }

      .warning-badge {
            display: inline-block;
            background: #ff4757;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
            margin-top: 10px;
      }

      @media (max-width: 600px) {
            .header h1 {
                  font-size: 1.8em;
            }

            .content {
                  padding: 20px;
            }
      }
      </style>
</head>

<body>
      <div class="container">
            <div class="header">
                  <h1>🎯 Upload File Lab</h1>
                  <p>Can You Bypass It?</p>
                  <span class="warning-badge">⚠️ VULNERABLE LAB</span>
            </div>

            <div class="content">
                  <div class="upload-section">
                        <form method="POST" enctype="multipart/form-data">
                              <div class="file-input-wrapper">
                                    <input type="file" name="file" id="fileInput" />
                                    <label for="fileInput" class="file-input-label">
                                          Chọn file để upload
                                    </label>
                              </div>
                              <button type="submit">🚀 Upload File</button>
                        </form>
                  </div>

                  <div class="divider"></div>

                  <div class="files-section">

                  </div>
            </div>
      </div>

      <script>
      // Show selected filename
      document.getElementById('fileInput').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Chọn file để upload';
            document.querySelector('.file-input-label').innerHTML =
                  fileName === 'Chọn file để upload' ?
                  '📁 ' + fileName :
                  '✅ ' + fileName;
      });
      </script>
</body>

</html>