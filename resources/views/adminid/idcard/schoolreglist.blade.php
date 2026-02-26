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
                                                <th>School Name</th>
                                                <th>Select Id Card Design</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($db_val as $index=>$categorys)
                                            <tr>
                                                <td>{{$index+1}}</td>
                                                <td>{{$categorys->name}}</td>
                                                @if($categorys->profileimg =='')
                                                <td>Not Selected</td>
                                                @else
                                                <td>
                                                    <img width="150" height="180" src="{{$categorys->profileimg}}/front.jpg">
                                                    <img width="150" height="180" src="{{$categorys->profileimg}}/back.jpg">
                                                </td>
                                                @endif
                                                <td>
                                                    <button type="button" onclick="remo('{{$categorys->id}}')">Remove</button>
                                                    <a href="{{url('upschool?dataid='.$categorys->id)}}">
                                                    <button type="button">update</button>
                                                    </a>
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
        // alert(event)
        $.ajax({
          type:'get',
          url:"{{ url('removeschool')}}",
          type: 'get',
          data: {
              img: event,
          },
          success: (data) => {
              location.href='schoolreglist';
            }
        });
      }
</script>