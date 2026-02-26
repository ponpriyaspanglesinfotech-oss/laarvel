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
                            <div class="card-title"><h3>Category</h3></div>
                            <div class="container mn-cnt" >
                                <div class="d-flex justify-content-center">
                                    <div class="d-80p p-20">
                                        <div class="">
                                            <form >
                                            @csrf
                                            <div class="form-group d-flex align-items-center justify-content-between ">
                                                <label for="">Category</label>
                                                <input type="text" class="form-control form-control-sm w-75"  placeholder="category" id="categoryName">
                                              </div>
                                             <div class="d-flex justify-content-center">
                                                <div>
                                                    <button type="button" style="cursor:pointer;"  onclick="postcat()"  class="btn btn-success btn-sm">save</button>
                                                    <button type="button" class="btn btn-danger btn-sm">cancel</button>
                                                </div>
                                             </div>
                                         </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="bootstrap-data-table-panel">
                                <div class="table-responsive">
                                    <table id="bootstrap-data-table-export" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>sl </th>
                                                <th>Category</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($db_val as $index=>$categorys)
                                            <tr>
                                                <td>{{$index+1}}</td>
                                                <td>{{$categorys->cat_name}}</td>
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
      function postcat( ){
        var category = $('#categoryName').val();
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
              // alert(category);

        if (category !='') {
          $.ajax({
            url: '{{url("categorycreate" ) }}',
            type: 'get',
            data: {
                _token: CSRF_TOKEN,
                category: category,
            },
            success: function(data) {
              // alert(data);
              location.reload();
            }
          });
        }
      }
</script>