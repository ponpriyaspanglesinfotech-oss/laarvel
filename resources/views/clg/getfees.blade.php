<div class="card-block card-dashboard">                  
	<table class="table table-striped table-bordered language-file" id="cart">
		<thead>
			<tr>
				<th>Fees</th>
				<th>Amount</th>
				<th>Pay Amount</th>
				<!-- <th>Total Amount</th> -->
				<th>balance Amount</th>
			</tr>
		</thead>
		<tbody>
			@foreach($indiacn as $index=>$indiacns)
			<tr class="item">
				<td>{{$indiacns->fees_type}}</td>
				<td class="fes_amt" id="amount{{$index+1}}">{{$indiacns->fees_amount}}</td>
				<td><input type="text" class="pay_amt" name="pay_amt{{$index+1}}" id="pay_amt{{$index+1}}" onkeyup="getval({{$index+1}})" 
					value="{{$indiacns->bal_amt }}"></td>
				<td class="bal_amt">0.00</td>
				<input type="hidden" class="bal_a" name="bal_amt{{$index+1}}" value="0">
				<input type="hidden" name="fees_type{{$index+1}}" value="{{$indiacns->id}}">
				<input type="hidden" class="pay_fees_amount" name="pay_fees_amount{{$index+1}}" value="{{$indiacns->pay_fees_amount}}">
			</tr>
			@endforeach
			<tr>
				<td><input type="hidden" name="getbal" class="getbal" value="0"></td>
				<td><input type="hidden" name="hidden" value="{{$count}}"></td>
				<td>Total Amount:{{$sum}}</td>
				<td>Balance Amount:<span id="getbal">0.00</span></td>
			</tr>
			<input type="hidden" name="total" class="total" value="{{$sum}}">
		</tbody>
	</table>
</div>