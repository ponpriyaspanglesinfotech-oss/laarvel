		@if ($event =='Hostel')
		<div class="col-md-6">
			<div class="form-group">
				<label for="projectinput4">Select Room</label>
				<select id="hos_trans" class="form-control" name="hos_trans">
					@foreach($indiacn as $sem)
					<option value="{{ $sem->rmname }}" >{{ $sem->rmname }}</option>
					@endforeach
				</select>
			</div>
		</div>
		@elseif ($event =='Transport')
		<div class="col-md-6">
			<div class="form-group">
				<label for="projectinput4">Select Transport</label>
				<select id="hos_trans" class="form-control" name="hos_trans">
					@foreach($indiacn as $sem)
					<option value="{{ $sem->bus_no }}" >{{ $sem->bus_no }} / {{ $sem->root_na }}</option>
					@endforeach
				</select>
			</div>
		</div>
		@else
		<input type="hidden" name="hos_trans" id="hos_trans" value="0">
		@endif