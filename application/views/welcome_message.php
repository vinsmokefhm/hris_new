<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title>Selamat Datang Di Halaman CodeIgniter</title>

<!-- 	<link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.min.css" rel="stylesheet">
	<link href="https://cdn.datatables.net/2.0.8/js/dataTables.min.js" rel="stylesheet"> -->

	


<!-- 	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/datatables.css" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/buttons.dataTables.css" /> -->



	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.bootstrap5.min.css" rel="stylesheet">








	<!-- <script src="<?php echo base_url(); ?>assets/DataTables/datatables.js"></script> -->

<!-- 	<link href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css" rel="stylesheet">
	<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.1.1/css/buttons.dataTables.min.css" rel="stylesheet">

	<link href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css" rel="stylesheet">
	<link href="https://cdn.datatables.net/buttons/3.0.2/css/buttons.dataTables.css" rel="stylesheet"> -->

	<style type="text/css">
        .dataTables_filter {
            margin-bottom: 15px;
        }
        .dt-buttons .btn {
        	font-size: 12px;
        	margin: 5px;
            background-color: transparent !important;
            border: 1px solid #007bff !important; /* Optional: to maintain Bootstrap border color */
            color: #007bff !important; /* Optional: to maintain Bootstrap text color */
        }


	::selection { background-color: #E13300; color: white; }
	::-moz-selection { background-color: #E13300; color: white; }

	body {
		background-color: #fff;
		margin: 40px;
		font: 13px/20px normal Helvetica, Arial, sans-serif;
		color: #4F5155;
	}

	a {
		color: #003399;
		background-color: transparent;
		font-weight: normal;
		text-decoration: none;
	}

	a:hover {
		color: #97310e;
	}

	h1 {
		color: #444;
		background-color: transparent;
		border-bottom: 1px solid #D0D0D0;
		font-size: 19px;
		font-weight: normal;
		margin: 0 0 14px 0;
		padding: 14px 15px 10px 15px;
	}

	code {
		font-family: Consolas, Monaco, Courier New, Courier, monospace;
		font-size: 12px;
		background-color: #f9f9f9;
		border: 1px solid #D0D0D0;
		color: #002166;
		display: block;
		margin: 14px 0 14px 0;
		padding: 12px 10px 12px 10px;
	}

	#body {
		margin: 0 15px 0 15px;
		min-height: 96px;
	}

	p {
		margin: 0 0 10px;
		padding:0;
	}

	p.footer {
		text-align: right;
		font-size: 11px;
		border-top: 1px solid #D0D0D0;
		line-height: 32px;
		padding: 0 10px 0 10px;
		margin: 20px 0 0 0;
	}

	#container {
		margin: 10px;
		border: 1px solid #D0D0D0;
		box-shadow: 0 0 8px #D0D0D0;
	}
	</style>
</head>
<body>

	<div id="container">
		<h1>Selamat Datang Di CodeIgniter!</h1>

		<div id="body">		
			<div class="container mt-5">
			    <table id="example" class="table table-striped table-bordered" style="width:100%">
			        <thead>
			            <tr>
			                <th>Name</th>
			                <th>Position</th>
			                <th>Office</th>
			                <th>Age</th>
			                <th>Start date</th>
			                <th>Salary</th>
			            </tr>
			        </thead>
			        <tbody>
			            <tr>
			                <td>Tiger Nixon</td>
			                <td>System Architect</td>
			                <td>Edinburgh</td>
			                <td>61</td>
			                <td>2011-04-25</td>
			                <td>$320,800</td>
			            </tr>
			            <tr>
			                <td>Garrett Winters</td>
			                <td>Accountant</td>
			                <td>Tokyo</td>
			                <td>63</td>
			                <td>2011-07-25</td>
			                <td>$170,750</td>
			            </tr>
			            <tr>
			                <td>Ashton Cox</td>
			                <td>Junior Technical Author</td>
			                <td>San Francisco</td>
			                <td>66</td>
			                <td>2009-01-12</td>
			                <td>$86,000</td>
			            </tr>
			            <tr>
			                <td>Cedric Kelly</td>
			                <td>Senior Javascript Developer</td>
			                <td>Edinburgh</td>
			                <td>22</td>
			                <td>2012-03-29</td>
			                <td>$433,060</td>
			            </tr>
			            <tr>
			                <td>Airi Satou</td>
			                <td>Accountant</td>
			                <td>Tokyo</td>
			                <td>33</td>
			                <td>2008-11-28</td>
			                <td>$162,700</td>
			            </tr>
			            <tr>
			                <td>Brielle Williamson</td>
			                <td>Integration Specialist</td>
			                <td>New York</td>
			                <td>61</td>
			                <td>2012-12-02</td>
			                <td>$372,000</td>
			            </tr>
			            <tr>
			                <td>Herrod Chandler</td>
			                <td>Sales Assistant</td>
			                <td>San Francisco</td>
			                <td>59</td>
			                <td>2012-08-06</td>
			                <td>$137,500</td>
			            </tr>
			            <tr>
			                <td>Rhona Davidson</td>
			                <td>Integration Specialist</td>
			                <td>Tokyo</td>
			                <td>55</td>
			                <td>2010-10-14</td>
			                <td>$327,900</td>
			            </tr>
			            <tr>
			                <td>Colleen Hurst</td>
			                <td>Javascript Developer</td>
			                <td>San Francisco</td>
			                <td>39</td>
			                <td>2009-09-15</td>
			                <td>$205,500</td>
			            </tr>
			            <tr>
			                <td>Sonya Frost</td>
			                <td>Software Engineer</td>
			                <td>Edinburgh</td>
			                <td>23</td>
			                <td>2008-12-13</td>
			                <td>$103,600</td>
			            </tr>
			            <tr>
			                <td>Jena Gaines</td>
			                <td>Office Manager</td>
			                <td>London</td>
			                <td>30</td>
			                <td>2008-12-19</td>
			                <td>$90,560</td>
			            </tr>		            
			        </tbody>
			    </table>
			</div>


			<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
			<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
			<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
			<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
			<script src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
			<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.bootstrap5.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
			<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
			<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
			<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>


			<script>
			    $(document).ready(function() {
			        $('#example').DataTable({
			            dom: 'Bfrtip',
			            buttons: [
			                {
			                    extend: 'copyHtml5',
			                    text: 'Copy',
			                    // className: 'btn btn-primary'
			                },
			                {
			                    extend: 'excelHtml5',
			                    text: 'Excel',
			                    // className: 'btn btn-primary'
			                },
			                {
			                    extend: 'csvHtml5',
			                    text: 'Csv',
			                    // className: 'btn btn-primary'
			                },
			                {
			                    extend: 'pdfHtml5',
			                    text: 'Pdf',
			                    // className: 'btn btn-primary'
			                }
			            ]
			        });
			    });
			</script>	
				
		</div>	

		<p class="footer">Page rendered in <strong>{elapsed_time}</strong> seconds. <?php echo  (ENVIRONMENT === 'development') ?  'CodeIgniter Version <strong>' . CI_VERSION . '</strong>' : '' ?></p>
	</div>

</body>
</html>
