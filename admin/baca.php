<?php
include 'inc/koneksi.php';
if (isset($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku']; 
    $sql = $con->query("SELECT * FROM buku WHERE id_buku='$id_buku'");
    $row = mysqli_fetch_assoc($sql);

    // Menyusun path file PDF berdasarkan data dari database
    $file_pdf = "assets/file_pdf/250200001.pdf";

    if (file_exists($file_pdf)) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Baca PDF</title>
            <script src="assets/pdfjs/build/pdf.js"></script>
            <style>
                #pdf-container {
                    width: 100%;
                    height: 80vh;
                    overflow: scroll;
                }
                canvas {
                    width: 100% !important;
                    height: auto !important;
                }
            </style>
        </head>
        <body>
            <h1>Baca Buku</h1>
            <div id="pdf-container">
                <canvas id="pdf-canvas"></canvas>
            </div>
            <script>
                const url = "<?php echo $file_pdf; ?>";
                pdfjsLib.getDocument(url).promise.then(function(pdf) {
                    pdf.getPage(1).then(function(page) {
                        const canvas = document.getElementById('pdf-canvas');
                        const context = canvas.getContext('2d');
                        const viewport = page.getViewport({ scale: 1.5 });
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;
                        page.render({
                            canvasContext: context,
                            viewport: viewport
                        });
                    });
                });
            </script>
        </body>
        </html>
        <?php
    } else {
        echo "<p>File tidak ditemukan.</p>";
    }
} else {
    echo "<p>Parameter id_buku tidak ada.</p>";
}
?>
