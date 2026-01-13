$(function () {
	"use strict";

	$("#example1").DataTable();

	$("#example2").DataTable({
		paging: true,
		lengthChange: false,
		searching: false,
		ordering: true,
		info: true,
		autoWidth: false,
	});

	$("#example").DataTable({
		dom: "Bfrtip",
		buttons: ["copy", "csv", "excel", "pdf", "print"],
	});

	$("#example_1").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "csv",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "pdf",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_1a").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "pdf",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_1b").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_1c").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_2").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "csv",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "pdf",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_2a").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "pdf",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_2b").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "copy",
				className: "btn btn-info",
			},
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#example_2c").DataTable({
		dom: "Bfrtip",
		buttons: [
			{
				extend: "excel",
				className: "btn btn-info",
			},
			{
				extend: "print",
				className: "btn btn-info",
			},
		],
	});

	$("#my_table_1").DataTable({
		paging: true,
		lengthChange: false,
		searching: true,
		ordering: false,
		info: true,
		autoWidth: false,
	});

	$("#my_table_1a").DataTable({
		paging: true,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: false,
		autoWidth: false,
	});

	$("#my_table_1b").DataTable({
		paging: false,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: false,
		autoWidth: false,
	});

	$("#my_table_2").DataTable({
		paging: true,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: true,
		autoWidth: false,
	});

	$("#my_table_2a").DataTable({
		paging: true,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: false,
		autoWidth: false,
	});

	$("#my_table_2b").DataTable({
		paging: false,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: false,
		autoWidth: false,
	});

	$("#tickets").DataTable({
		paging: true,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: true,
		autoWidth: false,
	});

	$("#productorder").DataTable({
		paging: true,
		lengthChange: true,
		searching: true,
		ordering: true,
		info: true,
		autoWidth: false,
	});

	$("#complex_header").DataTable();

	//--------Individual column searching

	// Setup - add a text input to each footer cell
	$("#example5 tfoot th").each(function () {
		var title = $(this).text();
		$(this).html('<input type="text" placeholder="Search ' + title + '" />');
	});

	// DataTable
	var table = $("#example5").DataTable();

	// Apply the search
	table.columns().every(function () {
		var that = this;

		$("input", this.footer()).on("keyup change", function () {
			if (that.search() !== this.value) {
				that.search(this.value).draw();
			}
		});
	});
}); // End of use strict
