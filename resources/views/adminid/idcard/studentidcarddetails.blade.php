@include('adminid.layouts.header')
<div class="content-wrap">
    <div class="main">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 p-r-0 title-margin-right">
                    <div class="page-header">
                        <div class="page-title">
                            <h1>Hello, <span>Welcome Here</span></h1>
                        </div>
                    </div>
                </div>
                <!-- /# column -->
                <div class="col-lg-4 p-l-0 title-margin-left">
                    <div class="page-header">
                        <div class="page-title">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                <li class="breadcrumb-item active">Table-Row-Select</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <!-- /# column -->
            </div>
            <!-- /# row -->
            <section id="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        
                        <div class="card">
                            <div class="bootstrap-data-table-panel">
                                <div class="table-responsive">
                                    <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                        <thead>

                                            <tr>
                                            <th>sl </th>
                                                <!-- <th>School Name</th> -->
                                                <th>Content</th>
                                                <th>Photo</th>
                                                <th>Class</th>
                                                <th>Enquiry</th>
                                            </tr>

                                        </thead>
                                        <tbody>
                                            @foreach($totalusers as $index=>$categorys)
                                            <tr>
                                                <td>{{$index+1}} </td>
                                                <!-- <th>School Name</th> -->
                                                <td>{{$categorys['name']}}
                                                   @foreach($categorys['detail'] as $detail) 
                                                    <p>{{$detail->id_content}} : {{$detail->id_value}}</p>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <img src="{{url('public/stud/stud_000/'.$categorys['imgphoto'])}}" width="150" height="150">
                                                </td>
                                                <td id="class_name">{{$categorys['stu_class']}}</td>
                                                <td>
                                                    @if($categorys['delflag']=='1')
                                                        <span class="btn-success p-3 ">Verified</span>
                                                    @else
                                                    <button type="button" class="btn btn-danger" onclick="remo({{$categorys['id']}})">Verify</button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /# card -->
                </div>
                <!-- /# column -->
            </section>
        </div>
        <!-- /# row -->
    </div>
</div>

@include('adminid.layouts.footer')                   
 <script type="text/javascript">
    function remo(event){
        var class_name =$('#class_name').html();
        // alert(class_name)
        $.ajax({
          type:'get',
          url:"{{ url('verifyidcard')}}",
          type: 'get',
          data: {
              img: event,
          },
          success: (data) => {
              location.href='studentidcarddetails?dataid='+class_name;
            }
        });
      }
</script>