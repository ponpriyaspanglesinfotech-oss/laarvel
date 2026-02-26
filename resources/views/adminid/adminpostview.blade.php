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
                    <li class="breadcrumb-item active">User Details</li>
                </ol>
            </div>
        </div>
    </div>
    <!-- /# column -->
</div>
<section id="main-content">
    <div class="row">
        <div class="col-lg-12 p-r-0 title-margin-right">
            <div class="page-header card">
                <div class="row">
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Name: <span>{{$db_val->name}}</span>
                            </h1>
                        </div>
                    </div>
                    <div class="col-lg-3 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Email: <span>{{$db_val->email}}</span></h1>
                        </div>
                    </div>
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Mob: <span>{{$db_val->mobile}}</span></h1>
                        </div>
                    </div>
                    <div class="col-lg-2 p-r-0 title-margin-right">
                        <div class="page-title">
                            <h1>Reg Date: <span>{{$db_val->created_at->format('Y-m-d ')}}
                                </span>
                            </h1>
                        </div>
                    </div>
                    <div class="col-lg-12 row p-r-0 title-margin-right text-center">
                        <div class="col-lg-3 p-r-0 title-margin-right text-center">
                            <h1>Post Details </h1>
                            <p>Post Id : {{$post->adsid}}</p>
                            <p>Category :  {{$post->nan_cat_id}}</p>
                            <p>Tittle  :  {{$post->tittle}}</p>
                        </div>
                        <div class="col-lg-3 p-r-0 title-margin-right text-center">
                            <h1>Price Details </h1>
                            <p>Price : {{$post->price}}</p>
                            <p>Offer :  {{$post->offer}}</p>
                            <p>Location  :  {{$post->location}}</p>
                        </div>
                        <div class="col-lg-3 p-r-0 title-margin-right text-center">
                            <h1>Discription Details </h1>
                            <p>Dis : {{$post->dis}}</p>
                        </div>
                    </div>
                </div>
                <div class="row ">
                    @foreach(File::glob('public/product/shop_000'.$post->id.'/*') as $key=>$file)
                    <div class="col-md-4" >
                        <h6>IMAGE {{$key+1}}<button  style="cursor: pointer;" onclick="rem('{{ $file }}')" class="float-right">Remove</button></h6>
                        <img src="{{ $file }}" class="img-responsive mb-3" style="width: 100%">
                    </div>
                    @endforeach
                </div>
                <div class="text-center">
                    <button class="btn btn-primary"
                        @if($post->delflag=='0')  onclick="postact('{{ $post->id }}','1')"> InActive @else  onclick="postact('{{ $post->id }}','0')"> Active @endif
                    </button>
                </div>
            </div>
            <!-- /# card -->
        </div>
        <!-- /# column -->
    </div>
    <!-- /# row -->
</section>
@include('adminid.layouts.footer')
<script type="text/javascript">
    function viewpost(event){
        location.href='adminpostview?dataid='+event;
    }
    function postact(event,event1){
        // alert(event1)
        $.ajax({
            type:'get',
            url:'postact',
            data:{
                dataid:event,
                event1:event1,
            },
            success: function(data){
                alert('Post Active successfully');
                location.reload();
            }
          });
    }
    function rem(event){
        // alert(event)
        $.ajax({
        type:'get',
        url:'removeimg',
        data:{dataid:event},
        success: function(data){
            alert('IMAGE Remove successfully');
            // location.reload();
        }
      });
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script> 