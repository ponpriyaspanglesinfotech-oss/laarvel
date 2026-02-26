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
                                    <li class="breadcrumb-item active">Table-Export</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <!-- /# column -->
                </div>
                <!-- /# row -->
                <section id="main-content">
                    <div class="col-lg-12">
                        <div class="card">
                            <h4 class="text-center">Reports</h4>
                           <div class="row m-2">
                            <label class="col-lg-4 text-center">Select From Date</label>
                            <input type="date" id="fromdate" class="col-lg-4 text-center form-control" />
                           </div> 
                           <div class="row m-2">
                            <label class="col-lg-4 text-center">Select To Date</label>
                            <input type="date" id="todate" class="col-lg-4 text-center form-control" />
                           </div>
                           <div class="text-center m-3">
                               <button type="button" class="btn btn-primary" onclick="getrep('days')">Go</button>
                           </div>
                            <div class="row">
                                <div class="col-lg-2 text-center  m-2">
                                   </button>
                               </div>
                               <div class="col-lg-5 text-center  m-2">
                                <div class="d-flex">
                                    <button type="button" class="p-2 btn btn-danger" onclick="getrep('mon')">Monthly
                                    </button>
                                    <button type="button" class="p-2 btn btn-primary" onclick="getrep('week')">Weekly
                                   </button>
                                   <button type="button" class="p-2 btn btn-success" onclick="getrep('year')">Yearly
                                   </button>
                               </div>
                               </div>
                               <div class="col-lg-3 text-center  m-2">
                               </div>
                            </div> 
                        </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>sl no</th>
                                                    <th>Register name</th>
                                                    <th>Number</th>
                                                    <th>mail</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="getid">
                                                @foreach($db_val as $index=>$registerlists)
                                                <tr>
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$registerlists->name}}</td>
                                                    <td>{{$registerlists->mobile}}</td>
                                                    <td>{{$registerlists->email}}</td>
                                                    <td><button type="button" onclick="getuser('{{$registerlists->id}}')">View Details</button></td>

                                                </tr>
                                                @endforeach
                                               
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <!-- /# card -->
                        </div>
                        <!-- /# column -->
                    </div>
                    <!-- /# row -->
@include('adminid.layouts.footer')
<script type="text/javascript">
    function getuser(event){
        location.href='admincustomerlistview?dataid='+event+'&&userid=cus';
    }
    function getrep(event){
        var fromdate =$('#fromdate').val();
        var todate =$('#todate').val();
        alert(fromdate);
        // alert(todate);
        $.ajax({
            type:'get',
            url:'getreport',
            data:{
                dataid:event,
                fromdate:fromdate,
                todate:todate,
            },
            success: function(data){
                // alert(data);
                $('#bootstrap-data-table-export').html(data)
            }
          });
    }
</script>
