<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>A4 Document</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.3.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <style>
    body,
    html {
      height: 100%;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      background-color: #f0f0f0;
    }

    .a4 {
      width: 210mm;
      min-height: 297mm;
      background: white;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      padding: 30px 20px;
      box-sizing: border-box;
      margin: 20px auto;
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .header {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 40px;
      width: 100%;
      margin-bottom: 60px;
      margin-top: 50px;
    }

    .header img {
      width: 90px;
      height: 90px;
      object-fit: contain;
    }

    .header .left {
      margin-right: 0;
    }

    .header .right {
      width: 90px;
      margin-left: 0;
    }

    .header center {
      position: static;
      transform: none;
      text-align: center;
      flex: 1;
      max-width: 400px;
    }

    .header p {
      margin: 5px 0;
      font-size: 14px;
      line-height: 1.4;
    }

    .content {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .content center h2 {
      margin-top: 0;
      margin-bottom: 30px;
      font-size: 28px;
      font-weight: bold;
      text-align: center;
    }

    table {
      width: 80%;
      border-collapse: collapse;
      margin: 0 auto 30px;
    }

    th,
    td {
      border: 1px solid #000;
      padding: 10px 8px;
      font-size: 13px;
      text-align: center;
      vertical-align: middle;
    }

    th {
      background-color: #f2f2f2;
      font-weight: bold;
    }

    .print-button {
      position: absolute;
      bottom: 10mm;
      right: 10mm;
      padding: 10px 20px;
      background-color: #007bff;
      color: white;
      border: none;
      cursor: pointer;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
      border-radius: 4px;
      font-weight: 500;
    }

    .download-pdf-button {
      position: absolute;
      bottom: 10mm;
      right: 50mm;
      padding: 10px 20px;
      background-color: #dc3545;
      color: white;
      border: none;
      cursor: pointer;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
      transition: transform 0.3s ease;
      border-radius: 4px;
      font-weight: 500;
    }

    .download-pdf-button:hover {
      transform: scale(1.1);
    }

    .print-button:hover {
      transform: scale(1.1);
    }

    @media print {
      .print-button,
      .download-pdf-button {
        display: none;
      }

      body {
        background-color: transparent;
      }

      .a4 {
        box-shadow: none;
        background-color: transparent;
        margin: 0;
      }
    }
  </style>
</head>

<body>
  <div class="a4" id="a4-container">
    <div class="header">
      <img src="../images/school_logo.png" class="left" alt="">
      <center>
        <p>Republic of the Philippines</p>
        <p>Region VII, Central Visayas</p>
        <p>Commission on Higher Education</p>
        <p><b>MADRIDEJOS COMMUNITY COLLEGE</b></p>
        <p>Crossing Bunakan, Madridejos, Cebu</p>
        <p>jamesnapalya79@gmail.com | #09096437668</p>
      </center>
      <img src="../images/madridejos.png" class="right" alt="">
    </div>
    <div class="content">
      <center>
        <h2>
          <?php
          if (isset($_GET['data'])) {
            $encodedData = $_GET['data'];
            $decodedData = json_decode(urldecode($encodedData), true);
            $dataToPrint = $decodedData['dataToPrint'];
            $isMixedBatch = $decodedData['isMixedBatch'];

            if ($isMixedBatch) {
              echo "LIST OF ALUMNI";
            } else {
              if (is_array($dataToPrint) && count($dataToPrint) > 0) {
                echo "LIST OF BATCH " . htmlspecialchars($dataToPrint[0]['batchYear']);
              } else {
                echo "No data to display.";
              }
            }
          } else {
            echo "No data provided.";
          }
          ?>
        </h2>
      </center>

      <table id="printTable" class="printable-table">
        <thead>
          <tr>
      
            <th>First Name</th>
            <th>Middle Name</th>
            <th>Last Name</th>
            <th>Course</th>
            <th>Batch</th>
            <th>Status</th>
            <th>Date Responded</th>
          </tr>
        </thead>
        <tbody id="printTableBody">
          <?php
          if (isset($dataToPrint)) {
            foreach ($dataToPrint as $row) {
              echo "<tr>" . $row['content'] . "</tr>";
            }
          }
          ?>
        </tbody>
      </table>
    </div>
    <button class="download-pdf-button" id="downloadPdfButton">Download PDF</button>
    <button class="print-button" id="printButton">Print</button>
  </div>

  <script>
    window.addEventListener('scroll', function () {
      var a4Container = document.getElementById('a4-container');
      var printButton = document.getElementById('printButton');
      var downloadPdfButton = document.getElementById('downloadPdfButton');

      if (window.pageYOffset > a4Container.offsetTop) {
        printButton.style.position = 'fixed';
        printButton.style.bottom = '10mm';
        printButton.style.right = '10mm';
        downloadPdfButton.style.position = 'fixed';
        downloadPdfButton.style.bottom = '10mm';
      } else {
        printButton.style.position = 'absolute';
        printButton.style.bottom = '10mm';
        printButton.style.right = '10mm';
        downloadPdfButton.style.position = 'absolute';
        downloadPdfButton.style.bottom = '10mm';
      }
    });

    // JavaScript for printing the A4 document content
    var printButton = document.getElementById('printButton');
    printButton.addEventListener('click', function () {
      window.print();
    });

    // Download PDF functionality
    var downloadPdfButton = document.getElementById('downloadPdfButton');
    downloadPdfButton.addEventListener('click', function () {
      var element = document.getElementById('a4-container');
      var opt = {
        margin: [12, 11, 12, 5],
        filename: 'alumni-list.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { orientation: 'portrait', unit: 'mm', format: 'a4' }
      };
      html2pdf().set(opt).from(element).save();
    });
  </script>
</body>

</html>