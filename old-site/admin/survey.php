<?php include 'includes/session.php'; ?>

<head>
<?php include 'includes/header.php'; ?>

<style>
  /* Navy Theme Styling */
  .content-wrapper {
    background-color: #f5f7fa;
  }

  .box-header-background {
    background: linear-gradient(135deg, #001f3f 0%, #003d7a 100%);
    color: white;
    padding: 25px 20px;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 4px 12px rgba(0, 31, 63, 0.15);
  }

  .box {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border: none;
    overflow: hidden;
  }

  .box-body {
    padding: 25px !important;
  }

  .btn-add-class {
    background: linear-gradient(135deg, #9b2c2c 0%, #c74141 100%) !important;
    border: none !important;
    border-radius: 6px !important;
    padding: 10px 18px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    box-shadow: 0 4px 12px rgba(155, 44, 44, 0.2) !important;
  }

  .btn-add-class:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(155, 44, 44, 0.3) !important;
  }

  /* Table Styling */
  .table-responsive {
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #9b2c2c #f0f0f0;
    border-radius: 6px;
  }

  .table-responsive::-webkit-scrollbar {
    height: 8px;
  }

  .table-responsive::-webkit-scrollbar-track {
    background: #f0f0f0;
    border-radius: 10px;
  }

  .table-responsive::-webkit-scrollbar-thumb {
    background-color: #9b2c2c;
    border-radius: 10px;
  }

  .table-responsive::-webkit-scrollbar-thumb:hover {
    background-color: #7a2222;
  }

  /* Table Styling */
  .table {
    margin-bottom: 0;
    border-radius: 6px;
    overflow: hidden;
  }

  .table thead {
    background: linear-gradient(135deg, #003d7a 0%, #001f3f 100%);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
  }

  .table thead th {
    border: none !important;
    padding: 18px 15px !important;
    vertical-align: middle;
  }

  .table tbody td {
    padding: 16px 15px !important;
    border: none !important;
    border-bottom: 1px solid #e8e8e8 !important;
    vertical-align: middle;
  }

  .table tbody tr {
    transition: all 0.3s ease;
  }

  .table tbody tr:hover {
    background-color: #f0f4f8 !important;
    box-shadow: inset 4px 0 0 #9b2c2c;
  }

  .table tbody tr:last-child td {
    border-bottom: none !important;
  }

  /* Status Badges */
  .badge-status {
    padding: 6px 12px !important;
    border-radius: 20px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.3px !important;
  }

  .badge-active {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    color: white;
    box-shadow: 0 4px 8px rgba(67, 233, 123, 0.3);
  }

  .badge-inactive {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    box-shadow: 0 4px 8px rgba(245, 87, 108, 0.3);
  }

  .badge-draft {
    background: linear-gradient(135deg, #feca57 0%, #ff9ff3 100%);
    color: white;
    box-shadow: 0 4px 8px rgba(254, 202, 87, 0.3);
  }

  /* Search Container */
  .search-container {
    display: flex;
    gap: 8px;
    align-items: center;
    background: white;
    padding: 8px 12px;
    border-radius: 6px;
    border: 2px solid #ddd;
    transition: all 0.3s ease;
  }

  .search-container:focus-within {
    border-color: #9b2c2c;
    box-shadow: 0 0 0 3px rgba(155, 44, 44, 0.1);
  }

  .search-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 8px 0;
    font-size: 14px;
    color: #333;
  }

  .search-input::placeholder {
    color: #999;
  }

  .search-button {
    background: #9b2c2c;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .search-button:hover {
    background: #7a2222;
    transform: scale(1.05);
  }

  .search-button svg {
    width: 18px;
    height: 18px;
  }

  /* Tools Buttons */
  .btn-tools {
    display: flex;
    gap: 6px;
  }

  .btn-tools .btn {
    padding: 6px 10px !important;
    font-size: 12px !important;
    border-radius: 4px !important;
    transition: all 0.3s ease;
  }

  .btn-edit {
    background: linear-gradient(135deg, #2c5aa0 0%, #4a7bc7 100%) !important;
    border: none !important;
    color: white !important;
  }

  .btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.3) !important;
  }

  .btn-delete {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
    border: none !important;
    color: white !important;
  }

  .btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 87, 108, 0.3) !important;
  }

  /* Header Section */
  .content-header h1 {
    color: white;
    font-weight: 700;
    font-size: 28px;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
  }

  .content-header h1 i {
    margin: 0 8px;
    opacity: 0.8;
  }

  .breadcrumb {
    background: rgba(255, 255, 255, 0.1) !important;
    border-radius: 6px;
    padding: 10px 15px !important;
    margin-top: 15px !important;
  }

  .breadcrumb li {
    color: rgba(255, 255, 255, 0.9) !important;
  }

  .breadcrumb a {
    color: white !important;
    transition: all 0.3s ease;
  }

  .breadcrumb a:hover {
    text-decoration: underline;
    opacity: 0.8;
  }

  /* Header Controls */
  .box-inline {
    display: flex;
    gap: 15px;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }

  /* Empty State */
  .empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #999;
  }

  .empty-state i {
    font-size: 48px;
    color: #ddd;
    margin-bottom: 20px;
  }

  .empty-state h3 {
    color: #666;
    margin-bottom: 10px;
  }

  /* Survey Info Card */
  .survey-info {
    background: linear-gradient(135deg, #f5f7fa 0%, #f9fbfc 100%);
    padding: 15px;
    border-radius: 6px;
    border-left: 4px solid #9b2c2c;
    margin-bottom: 20px;
  }

  .survey-info h5 {
    color: #333;
    margin-bottom: 8px;
    font-weight: 600;
  }

  .survey-info p {
    color: #666;
    font-size: 13px;
    margin-bottom: 0;
    line-height: 1.6;
  }

  /* Alert Styling */
  .alert {
    border-radius: 6px !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
    padding: 15px 20px !important;
  }

  .alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%) !important;
    color: #155724 !important;
  }

  .alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%) !important;
    color: #721c24 !important;
  }

  @media (max-width: 768px) {
    .box-inline {
      flex-direction: column;
    }

    .search-container {
      width: 100%;
    }

    .table {
      font-size: 12px;
    }

    .btn-tools {
      flex-direction: column;
    }
  }
</style>

</head>
<html>
<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/menubar.php'; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header box-header-background">
        <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
          <div>
            <h1>
              <i class="fa fa-clipboard-list"></i> Survey Management
            </h1>
            <p style="font-size: 14px; margin-top: 8px; opacity: 0.9;">Create, manage, and distribute surveys to alumni</p>
          </div>
          <div class="box-inline" style="margin: 0;">
            <a href="#addnew" data-toggle="modal" class="btn-add-class btn btn-primary btn-sm btn-flat">
              <i class="fa fa-plus-circle"></i> Create Survey
            </a>
          </div>
        </div>

        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li>Content Management</li>
          <li class="active">Surveys</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <?php
        if (isset($_SESSION['error'])) {
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='fa fa-exclamation-circle'></i> Error</h4>
              " . $_SESSION['error'] . "
            </div>
          ";
          unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='fa fa-check-circle'></i> Success</h4>
              " . $_SESSION['success'] . "
            </div>
          ";
          unset($_SESSION['success']);
        }
        ?>

        <!-- Survey Info -->
        <div class="survey-info">
          <h5><i class="fa fa-info-circle"></i> About Surveys</h5>
          <p>Surveys help you gather feedback and insights from your alumni community. You can target specific batches, courses, or send to all alumni. Set start and end dates to control survey availability.</p>
        </div>

        <div class="row">
          <div class="col-xs-12">
            <div class="box">
              <div class="box-body">
                <!-- Search Section -->
                <div style="margin-bottom: 20px;">
                  <div class="search-container">
                    <i class="fa fa-search" style="color: #999;"></i>
                    <input type="text" class="search-input" id="search-input" placeholder="Search surveys by title or description...">
                    <button class="search-button" onclick="filterTable()">
                      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                      </svg>
                    </button>
                  </div>
                </div>

                <div class="table-responsive">
                  <table id="example1" class="table table-bordered">
                    <thead>
                      <tr>
                        <th width="25%"><i class="fa fa-clipboard"></i> Survey Title</th>
                        <th width="30%"><i class="fa fa-align-left"></i> Description</th>
                        <th width="12%"><i class="fa fa-calendar"></i> Start Date</th>
                        <th width="12%"><i class="fa fa-calendar"></i> End Date</th>
                        <th width="10%"><i class="fa fa-tag"></i> Status</th>
                        <th width="11%"><i class="fa fa-cogs"></i> Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php include 'fetch_data/fetch_dataSurvey.php'; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/survey_modal.php'; ?>
  </div>
  <?php include 'includes/scripts.php'; ?>
  <script>
    // Enhanced Search/Filter Function
    function filterTable() {
      var input, filter, table, tr, td, i, txtValue;
      input = document.getElementById("search-input");
      filter = input.value.toUpperCase();
      table = document.getElementById("example1");
      tr = table.getElementsByTagName("tr");

      for (i = 1; i < tr.length; i++) {
        tr[i].style.display = "none";
        td = tr[i].getElementsByTagName("td");
        
        for (var j = 0; j < td.length; j++) {
          if (td[j]) {
            txtValue = td[j].textContent || td[j].innerText;
            if (txtValue.toUpperCase().indexOf(filter) > -1) {
              tr[i].style.display = "";
              break;
            }
          }
        }
      }
    }

    // Real-time search on input
    document.getElementById("search-input").addEventListener("keyup", filterTable);

    $(document).ready(function () {
      // Function to fetch content from the server
      function fetcheventData(id, successCallback, errorCallback) {
        $.ajax({
          url: 'survey_row.php',
          type: 'GET',
          data: { id: id },
          dataType: 'json',
          success: successCallback,
          error: errorCallback
        });
      }

      // Use event delegation for the Edit button
      $(document).on('click', '.open-modal', function () {
        var id = $(this).data('id');
        console.log('Edit button clicked for ID:', id);

        // Fetch event data via AJAX
        fetcheventData(id, function (response) {
          console.log('Received data:', response);

          try {
            $('#editId').val(id);
            $('#edit_survey_title').val(response.survey_title);
            $('#edit_survey_desc').val(response.survey_desc);
            $('#edit_survey_start').val(response.survey_start);
            $('#edit_survey_end').val(response.survey_end);

            // Handle survey_batch multi-select
            if (response.survey_batch) {
              console.log('Setting survey_batch:', response.survey_batch);
              $('#edit_survey_batch').val(Array.isArray(response.survey_batch) ? response.survey_batch : [response.survey_batch]);
            } else {
              $('#edit_survey_batch').val([]);
            }

            // Handle survey_courses multi-select
            if (response.survey_courses) {
              console.log('Setting survey_courses:', response.survey_courses);
              $('#edit_survey_courses').val(Array.isArray(response.survey_courses) ? response.survey_courses : [response.survey_courses]);
            } else {
              $('#edit_survey_courses').val([]);
            }

            // Check if selectpicker is initialized
            if ($.fn.selectpicker) {
              $('#edit_survey_batch, #edit_survey_courses').selectpicker('refresh');
            } else {
              console.warn('Bootstrap Select not initialized');
            }

            // Show the edit modal after setting the form fields
            $('#editModal').modal('show');
          } catch (error) {
            console.error('Error while populating form:', error);
          }
        }, function (xhr, status, error) {
          console.error('AJAX Error:', status, error);
          console.log('Response Text:', xhr.responseText);
        });
      });

      // Use event delegation for the Delete button
      $(document).on('click', '.open-delete', function () {
        var id = $(this).data('id');
        console.log('Delete button clicked for ID:', id);

        // Make an AJAX request to fetch job details
        $.ajax({
          url: 'survey_row.php',
          type: 'GET',
          data: { id: id },
          dataType: 'json',
          success: function (response) {
            console.log('Received delete data:', response);
            // Populate modal with alumni name
            $('.deleteId').val(id); // Update value of deleteId input field
            $('.edit_survey_title').text(response.survey_title);

            // Show the delete confirmation modal
            $('#deleteModal').modal('show');

            // Store the ID in a data attribute of the delete button
            $('.btn-confirm-delete').data('id', id);
          },
          error: function (xhr, status, error) {
            console.error('AJAX Error:', status, error);
            console.log('Response Text:', xhr.responseText);
          }
        });
      });

      $('#addSurveyForm').on('submit', function (event) {
        event.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
          type: 'POST',
          url: 'survey_add.php',
          data: formData,
          dataType: 'json',
          success: function (response) {
            if (response.status === 'success') {
              showAlert('success', response.message);
            } else {
              showAlert('error', response.message);
            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
            console.log('Error details:', textStatus, errorThrown);
            console.log('Response Text:', jqXHR.responseText);
            showAlert('error', 'An unexpected error occurred.');
          }
        });
      });

      $('#editSurveyForm').on('submit', function (event) {
        event.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
          type: 'POST',
          url: 'survey_edit.php',
          data: formData,
          dataType: 'json',
          success: function (response) {
            if (response.status === 'success') {
              showAlert('success', response.message);
            } else if (response.status === 'info') {
              showAlertEdit('info', response.message);
            } else {
              showAlert('error', response.message);
            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
            console.log('Error details:', textStatus, errorThrown);
            console.log('Response Text:', jqXHR.responseText);
            showAlert('error', 'An unexpected error occurred.');
          }
        });
      });

      $('#deleteSurveyForm').on('submit', function (event) {
        event.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
          type: 'POST',
          url: 'survey_delete.php',
          data: formData,
          dataType: 'json',
          success: function (response) {
            console.log('Raw response:', response);
            if (response.status === 'success') {
              showAlert('success', response.message);
            } else {
              showAlert('error', response.message);
            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
            console.log('Error details:', textStatus, errorThrown);
            console.log('Response Text:', jqXHR.responseText);
            showAlert('error', 'An unexpected error occurred.');
          }
        });
      });

      function showAlert(type, message) {
        Swal.fire({
          position: 'top-end',
          icon: type,
          title: message,
          showConfirmButton: false,
          timer: 2500,
          willClose: () => {
            if (type === 'success') {
              location.reload();
            }
          }
        });
      }

      function showAlertEdit(type, message) {
        let iconType = 'info';
        let title = 'Oops...';

        switch (type) {
          case 'info':
            iconType = 'info';
            title = 'Oops...';
            break;
        }

        Swal.fire({
          icon: iconType,
          title: title,
          text: message,
          confirmButtonText: 'OK',
          customClass: {
            title: 'swal-title',
            htmlContainer: 'swal-text',
            confirmButton: 'swal-button'
          }
        });
      }
    });
  </script>

</body>

</html>