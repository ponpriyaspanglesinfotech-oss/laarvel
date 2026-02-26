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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="bootstrap-data-table-panel">
                                    <div class="table-responsive">
                                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Sl no</th>
                                                    <th>Post ID</th>
                                                    <th>Tittle name</th>
                                                    <th>Posted Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($db_val as $index=> $db_vals)
                                                <tr>
                                                    <td>{{$index+1}}</td>
                                                    <td>{{$db_vals->adsid}}</td>
                                                    <td>{{$db_vals->tittle}}</td>
                                                    <td>
                                                        {{ Carbon\Carbon::parse($db_vals->created_at)->format('d-m-Y h:i A') }}
                                                        </td>
                                                    <td>
                                                        @if($db_vals->delflag=='1')        Active 
                                                        @else 
                                                            InActive 
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button  style="cursor: pointer;" onclick="viewpost('{{$db_vals->id}}')" type="button" class="btn btn-primary">View</button>
                                                    </td>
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
    function viewpost(event){
        location.href='adminpostview?dataid='+event+'&&userid=shop';
    }
</script>