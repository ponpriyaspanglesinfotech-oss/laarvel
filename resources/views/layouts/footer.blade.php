<!-- BEGIN VENDOR JS-->
	
	<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
	
	<!-- select2 end -->
	<script src="{{url('public/clg/app-assets/vendors/js/core/jquery-3.2.1.min.js')}}" type="text/javascript"></script>
	<!-- select2  -->
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<script src="{{url('public/clg/app-assets/vendors/js/core/popper.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/core/bootstrap.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/perfect-scrollbar.jquery.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/prism.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/jquery.matchHeight-min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/screenfull.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/pace/pace.min.js')}}" type="text/javascript"></script>
	<!-- BEGIN VENDOR JS-->
	<!-- BEGIN PAGE VENDOR JS-->
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/datatables.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/dataTables.buttons.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/buttons.flash.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/jszip.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/pdfmake.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/vfs_fonts.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/buttons.html5.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/datatable/buttons.print.min.js')}}" type="text/javascript"></script>
	<!-- END PAGE VENDOR JS-->
	<!-- BEGIN PAGE VENDOR JS-->
	<!-- <script src="{{url('public/clg/app-assets/vendors/js/chartist.min.js')}}" type="text/javascript"></script> -->
	<!-- END PAGE VENDOR JS-->
	<!-- BEGIN APEX JS-->
	<script src="{{url('public/clg/app-assets/js/app-sidebar.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/js/notification-sidebar.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/js/customizer.js')}}" type="text/javascript"></script>

	<!-- BEGIN PAGE VENDOR JS-->
	<script src="{{url('public/clg/app-assets/vendors/js/moment.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/fullcalendar.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/vendors/js/jquery-ui.min.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/js/components-modal.min.js')}}"></script>
	<!-- END PAGE VENDOR JS-->
	
	<!-- BEGIN PAGE LEVEL JS-->
	<script src="{{url('public/clg/app-assets/js/dashboard.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/js/fullcalendar.js')}}" type="text/javascript"></script>
	<script src="{{url('public/clg/app-assets/js/data-tables/datatable-advanced.js') }}" type="text/javascript"></script>

	<!-- END PAGE LEVEL JS-->
	<script type="text/javascript">
		$('#example').DataTable({
			destroy: true,
		  language: {
		    lengthMenu: 'Show _MENU_ entries',
		    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
		    infoEmpty: 'No entries available',
		    infoFiltered: '(filtered from _MAX_ total entries)',
		    zeroRecords: 'No matching records found',
		    search: 'Search:',
		    paginate: {
		      first: 'First',
		      last: 'Last',
		      next: 'Next',
		      previous: 'Previous'
		    }
		  }
		})
	</script>
	</body>
</html>