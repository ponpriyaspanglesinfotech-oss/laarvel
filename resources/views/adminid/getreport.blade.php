@foreach($db_val as $index=>$registerlists)
<tr>
    <td>{{$index+1}}</td>
    <td>{{$registerlists->name}}</td>
    <td>{{$registerlists->mobile}}</td>
    <td>{{$registerlists->email}}</td>
    <td><button type="button" onclick="getuser('{{$registerlists->id}}')">View Details</button></td>
</tr>
@endforeach