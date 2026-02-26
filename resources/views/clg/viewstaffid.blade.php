@include('layouts.header')
		<div class="main-content">
			<div class="content-wrapper">
				<!--Statistics cards Starts-->
				<div class="row">
					<div class="col-md-12">
						<div class="content-header"> STAFF Details</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="card">
							<div class="card-header">
								<h4 class="card-title" id="horz-layout-basic"></h4>
							</div>
							<div class="card-body">
								<div class="px-5">
									<form class="form form-horizontal" method="POST" action="" id="image-upload">
										<input type="hidden" name="dataid" value="{{$indiacn->id}}">
										<div class="form-body">
											<div class="form-group row">
												<div class="col-md-4 label-control card">
													<p>ID No: {{$indiacn->sta_id}}</p>
													<p>Teaching: 	@if($indiacn->sta_non =='Staff' )Teaching
													@else
													Non-Teaching 
													@endif
													</p>
													<p>Date of Joing: {{$indiacn->sta_joing_year}}</p>
													<p>Gender: {{$indiacn->sta_gender}}</p>
												</div>
												<div class="col-md-4 label-control card">
													<p>Email: {{$indiacn->sta_email}}</p>
													<p>Mobile Number: {{$indiacn->sta_mob}}</p>
													<p>Aadhar Number: {{$indiacn->sta_adhar}}</p>
													<p>Date of Brith: {{$indiacn->sta_dob}}</p>
												</div>
												<div class="col-md-4 label-control card">
													<p>Bank Name: {{$indiacn->sta_bnk}}</p>
													<p>Bank Branch: {{$indiacn->sta_brn}}</p>
													<p>IFSC Code: {{$indiacn->sta_ifsc}}</p>
													<p>Account Number: {{$indiacn->sta_acc}}</p>
													
												</div>
												<div class="col-md-4 label-control card">
													<p>Staff Photo:
														<br>
														<img class="img1" width="180" height="220" src="{{url('public/staff/staff_'.$indiacn->sta_id.'/photo/'.$indiacn->sta_photo)}}"></p>
												</div>
												<div class="col-md-4 label-control card">
													<p>Staff Sign:
														<br>
														<img class="img1" width="140" height="180" src="{{url('public/staff/staff_'.$indiacn->sta_id.'/sign/'.$indiacn->sta_sign)}}"></p>
												</div>
											</div>
											@if($indiacn->sta_non =='Staff' )

											<div class="form-group row">
												<label class="col-md-4 label-control" for="projectinput2">Qualification BSC (N) Experience & Counsling ID : 
													<p class="fw-bold">{{$indiacn->sta_epx_bsc}} / {{$indiacn->sta_epx_bsc_ci}}</p>
												</label>
												<label class="col-md-4 label-control" for="projectinput2">Qualification MSC (N) Experience & Counsling ID : 
													<p class="fw-bold">{{$indiacn->sta_epx_msc}} / {{$indiacn->sta_epx_msc_ci}}</p>
												</label>
												<label class="col-md-4 label-control" for="projectinput2">Qualification PhD (N) Experience & Counsling ID : 
													<p class="fw-bold">{{$indiacn->sta_epx_phd}} / {{$indiacn->sta_epx_phd_ci}}</p>
												</label>
											</div>
											@else
											<div class="form-group row">
												<label class="col-md-4 label-control" for="projectinput2">Experience : 
													<p class="fw-bold">{{$indiacn->sta_exp}} </p>
												</label>
											</div>
											@endif
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="card" style="background-color: #ccccb3;">
							<!-- <div class="card-header">
								<h5><b><b>Student Admission Notes:</b></b></h5>
							</div>
							<div class="px-3">
								<p>Admitting new students will automatically generate an enrollment to the selected class in the running session. Please check and recheck the informations you have inserted because once you admit new student, you won't be able to edit his/her class,roll,section without promoting to the next session.</p>
								<br>
							</div> -->
						</div>
					</div>
				</div>
			</div>
		</div>
		<footer class="footer footer-static footer-light">
			<p class="clearfix text-muted text-sm-center px-2">
				<span>
					Copyright  &copy; <script>document.write(new Date().getFullYear())</script>  <a href="http://srjstechnologies.com" id=" " target="_blank" class="text-bold-800 primary darken-2" ><b> SRJS Technologies</b> </a>, All rights reserved. 
				</span>
			</p>
		</footer>
	</div><!-- data color-->
</div><!-- wrapper close-->
<style>.exp_vlss{display: none;}</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
@include('layouts.footer')