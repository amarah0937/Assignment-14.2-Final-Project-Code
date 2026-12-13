<?php
    // Start the session
    session_start();

    // Check if the user is logged in
    if(!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Princess Tiana's Diary</title>
        <link rel="stylesheet" href="main.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    </head>

    <body>
        <header>
            <h1>Tia's Diary</h1>
            <?php include 'menu.php'; ?>
        </header>

        <main style="margin: 2%; justify-content: center;">
            <!--JSON file write-->
            <!-- Select a file to write to-->
            <button id="selectFileBtn" type="button">Select JSON File</button>
            <span id="fileStatus">No file selected</span>
            <br><br>

            <!--Capture diary entry-->
            <form id="jsonForm">
                <label for="dEntry">Enter your Diary Entry:</label>
                <textarea id="dEntry" name="text" rows="6" cols="40" placeholder="Diary Entry: "></textarea>
                <button type="submit" id="saveBtn">Submit</button>
            </form>
        </main>

        <script>
            let fileHandle;

            //Let the user pick the existing JSON file
            // event listener for button click
            document.getElementById('selectFileBtn').addEventListener('click', async () => {
                try {
                    // grab local file - search for JSON file
                    [fileHandle] = await window.showOpenFilePicker({
                        types: [{
                            description: 'JSON Files',
                            accept: { 'application/json': ['.json'] }
                        }]
                    });

                // display file name
                document.getElementById('fileStatus').textContent = `Selected: ${fileHandle.name}`;
                } 
                catch (err) {
                    // error message
                    console.error('File selection canceled or failed:', err);
                }
            });

            // Save input to JSON file
            // event listener for button click
            document.getElementById('jsonForm').addEventListener('submit', async function(event) {
                event.preventDefault();
                if (!fileHandle) return;
                try {
                    // Read the current file content
                    const file = await fileHandle.getFile();
                    const text = await file.text();
                    
                    // Parse existing JSON
                    const existingData = text.trim() ? JSON.parse(text) : [];

                    // format JSON key value pair
                    existingData.push({
                        text: document.getElementById('dEntry').value
                    });

                    // append JSON entry
                    const writable = await fileHandle.createWritable();
                    await writable.write(JSON.stringify(existingData, null, 2));
                    await writable.close();

                    // Clear the textbox
                    document.getElementById('dEntry').value = '';
                    alert('Entry appended successfully!');
                } 
                catch (err) {
                    // error message
                    console.error('Failed to update JSON:', err);
                    alert('Could not update file. Check console for details.');
                }
            });
        </script>
        
        <footer>

        </footer>
    </body>
</html>