<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('jq/jquery.js') }}"></script>
    <title>Almighty Arrows Christian Schools</title>
</head>
<style>
    /* body{background-color:lightgray;} */
    .teach, #grad, .teach1, .teach2, .teach3 {
      display:none;
    }
</style>
<body>
    <h2 style="text-align:center"></h2>
    {{-- <x-logins /> --}}
   

                <style>
                    form{
                        width: 50%;
                        margin: auto;
                        margin-top: 7%;
                     
                    }
                    label{ font-size:15pt; font-variant: bold; }
                </style>
                
              <form method="POST" id="teachregister"  action="/loginalmighty" onsubmit="">
                @csrf
               <div class="container">
                
                <div class="row">
                  {{-- <img src="C:\Users\USER\Downloads\biz\farmland\public\images\phil.jpg" style='width:20%' alt=""> --}}
                <img src="{{ asset('images/almight.jpeg') }}" style='max-width:30%; max-height:30%;margin:auto;'  alt=""> 
                  <!-- <i><p class="text-center text-italic" style="">Welcome to</p></i> -->
                  <h2 style= "text-align:center; color:#4A0000; font-size:20pt;">Dominion City Academy  </h2>
                  <i><b><p class="text-center text-italic" style="margin-top: 0;padding-top:0"> (AACS Staff)</p></b></i>
                  <div class="col-md-6">
                     @if(Session::has('fail'))
                  <div> {{ Session::get('fail') }}</div>
                  @endif
                   <label for="exampleInputPassword1" class="form-label">Username</label>
                  <input type="text" id="username" name="username" class="form-control" >
              
                  </div>
                  <div class="col-md-6">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                  <input type="password" id="password" name="password" class="form-control" >
               
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                   <br> <label for="exampleInputPassword1" class="form-label">Section</label>
                    <select name="section" id="sect" class="form-control">
                      <option value=""></option>
                 
                      <option value="Basic">Basic </option>
                   
                      <option value="Advance">Advance</option>
 </select>
                  </div></div>
                  <div class="row">
                  <div class="col-md-12 teach">
                    <br> <label for="exampleInputPassword1" class="form-label">Arms</label>
                     <select name="arm" id="sect1" class="form-control">
                      {{-- <select name="Class_addmission" class="form-control" id="classAddmission"> --}}
                      <option value=""></option>
                
                  <option value="Basic">Basic</option>
                  <option value="Advance">Advance</option>
                 
 {{-- </select> --}}
     </select>
  </select>
                   </div></div>
                   <div class="row">

                    
                   </div>
                   <div class="row">

                    
                   </div>
                   <div class="row">

                    
                   </div>
                   <div class="row">

                   </div>
                   <div class="row">

                  
                  
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <br>  <button type="submit" style="background-color:#4A0000;color:white;" id="submit" class="btn btn- form-control">Login </button>

                  </div>
                </div>
                </div>
                
               </div>
                
               
               
                
                
      
              </form>
            {{-- </div>
            
          </div>
        </div> --}}
      
      </div>
      <script>
       $(document).ready(function(){
        $('#sect1').on('change', function(){
          x=$('#sect1').val();
          if (x=='secondary'){
            $('.teach1').show();
            $('.teach2').hide();
            $('.teach3').hide();

          }else if(x=='primary'){
            $('.teach1').hide();
            $('.teach2').show();
            $('.teach3').hide();

          }else if(x=='nursery'){
            $('.teach1').hide();
            $('.teach2').hide();
            $('.teach3').show();

          }else{
            $('.teach1').hide();
            $('.teach2').hide();
            $('.teach3').hide();
          }
        })
    
    $('#sect').on('change', function(){

     x= $('#sect').val();
     if(x=='teacher'){
      $('.teach').show();
     } else{
      $('.teach').hide();
      $('.teach1').hide();
      $('.teach2').hide();
      $('.teach3').hide();



     }
    });

$('#teacher').on('change', function(){
  x=$('#teacher').val();
  if(x=='class'){
$('#grad').show();
  } else{
$('#grad').hide();

  }

})

        $(document).on('click', "#ubmit", function(e){
      
          e.preventDefault();
          alert('welcome to science');
          $.ajax({
          type:"Post",  
          url:"/login",
          dataType: "json"
        });
        });
      });
      </script>
</body>
</html>