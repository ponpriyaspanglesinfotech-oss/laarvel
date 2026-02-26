@include('layouts.header')
<div class="main-content">
	<div class="content-wrapper" style="padding: 25px 30px;"><!--Statistics cards Starts-->
			<!--row start-->
			<div class="col-12">
				<div class="row">                
					<div ><h4><b>Running Session :&nbsp;</b></h4></div>
					<div>                  
							<!-- <select class="form-control form-control-sm" id="SmallSelect" style="background-color: transparent; ">
											<option selected="">Select Session</option>
											<option value="1">2018-2019</option>
											<option value="2">2019-2020</option>
											<option value="3">2020-2021</option>
							</select> -->
					</div>
				</div>                
			</div>
			<!--row ends-->
			<!--first row start-->              
			<div class="row">
				<!-- Card Start -->
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-nepal">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">{{{$clg_admit_student}}}</h3>
										<span>STUDENT</span>
									</div>
									<!-- <div class="media-right white text-right">
										<img src="https://png.icons8.com/ios/50/ffffff/students-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2"></div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-ibiza-sunset">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">{{$stff_details}}</h3>
										<span>Staff</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/material/60/ffffff/classroom.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart1" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-green-tea">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">{{$nonstaff}}</h3>
										<span>Non-Staff</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/metro/50/ffffff/family.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart2" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                       
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-pomegranate">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">50</h3>
										<span>Transport</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/ios/55/ffffff/calculator-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart3" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
							</div>
						</div>
					</div>
				</div>
				<!-- Card end -->
			</div>
			<!--first row end-->
			<!--second row start-->
			<div class="row">
				<!-- Card Start -->
					<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-blackberry">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">50</h3>
										<span>ATTENDANCE</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/ios/50/ffffff/attendance-mark-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart6" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                       
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-purple-bliss">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">{{$student_aten}}</h3>
										<span>Today Student Present</span>
									</div>
									<!-- <div class="media-right white text-right">
										<img src="https://png.icons8.com/ios/50/ffffff/bus-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart4" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2"></div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-pomegranate">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">{{$student_abten}}</h3>
										<span>Today Student Absent</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/ios/55/ffffff/lab-items-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart5" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
							</div>
						</div>
					</div>
				</div>
			
				<div class="col-xl-3 col-lg-6 col-md-6 col-12">
					<div class="card gradient-ibiza-sunset">
						<div class="card-body">
							<div class="card-block pt-2 pb-0">
								<div class="media">
									<div class="media-body white text-left">
										<h3 class="font-large-1 mb-0">50</h3>
										<span>QUERIES</span>
									</div>
									<!-- <div class="media-right white text-right">
										<i><img src="https://png.icons8.com/ios/50/ffffff/questions-filled.png"></i>
									</div> -->
								</div>
							</div>
							<div id="Widget-line-chart7" class="height-75 WidgetlineChart WidgetlineChartshadow mb-2">                              
							</div>
						</div>
					</div>
				</div>
				<!-- Card end -->
			</div>
			<!--second row end-->              
			
	</div>
	<!--Statistics cards Ends-->
</div>
<!--Main Content Ends-->

<footer class="footer footer-static footer-light">
	<p class="clearfix text-muted text-sm-center px-2">
		<span>
			Copyright  &copy; <script>document.write(new Date().getFullYear())</script>  <a href="http://srjstechnologies.com" id=" " target="_blank" class="text-bold-800 primary darken-2" ><b> SRJS Technologies</b> </a>, All rights reserved. 
		</span>
	</p>
</footer>

</div><!-- data color-->
</div><!-- wrapper close-->
<!-- ////////////////////////////////////////////////////////////////////////////-->
@include('layouts.footer')
