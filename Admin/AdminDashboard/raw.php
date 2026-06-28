<div class="upload-form">
        <h2>Upload PDF</h2>
        <form action="?user_id=<?php echo htmlspecialchars($user_id); ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" id="user_id" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>" required>
            <input type="hidden" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required>
            <input type="file" name="pdf_file" accept="application/pdf" required>
            <input type="submit" value="Upload PDF" name="submit">
        </form>
    </div>

    <div class="pdf-list">
        <h2>Uploaded PDF Files</h2>
        <?php
        // Displaying uploaded PDF files
        if ($pdf_result->num_rows > 0) {
            while($row = $pdf_result->fetch_assoc()) {
                echo "<p><span>PDF File:</span> <a href='../uploads/" . htmlspecialchars($row["pdf_name"]) . "' target='_blank'>" . htmlspecialchars($row["pdf_name"]) . "</a></p>";
            }
        } else {
            echo "<p>No PDF files uploaded yet.</p>";
        }
        ?>
    </div>